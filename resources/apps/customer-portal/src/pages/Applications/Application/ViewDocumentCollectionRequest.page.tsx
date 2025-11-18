import { NavigationBack } from '@/components/common/NavigationBack.component';
import { useFinishCustomerDocumentCollection } from '@/hooks/DocumentCollection/useFinishCustomerDocumentCollection';
import { useGetCustomerDocumentCollectionRequest } from '@/hooks/DocumentCollection/useGetCustomerDocumentCollectionRequest';
import { useUploadCustomerDocumentCollectionDocument } from '@/hooks/DocumentCollection/useUploadCustomerDocumentCollectionDocument';
import { zodResolver } from '@hookform/resolvers/zod';
import { Typography, useMediaQuery } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  DOCUMENT_UPLOAD_MAX_FILE_SIZE,
  DocumentCollectionFinish,
  DocumentCollectionPrivacy,
  documentCollectionPrivacyFormSchema,
  DocumentCollectionPrivacyFormSchema,
  DocumentCollectionStepper,
  DocumentCollectionUpload,
  documentCollectionUploadFormSchema,
  DocumentCollectionUploadFormSchema,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  useNavigation,
  useSequentialDocumentCollectionFileUpload,
  useStepper,
  useValidatedParams,
} from '@nodifi/ui';
import { FileRequestData } from '@nodifi/ui/src/hooks/DocumentCollection/useSequentialDocumentCollectionFileUpload';
import { useCallback, useEffect, useMemo, useRef } from 'react';
import { useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const ViewDocumentCollectionRequest = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams('application');
  const { structure } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        structure
          ? paths.applications.application.business.href(application)
          : paths.applications.application.individual.href(application)
      ),
    navigateLabel: 'Application',
  });

  const { data: documentCollectionRequest, isSuccess } = useGetCustomerDocumentCollectionRequest(application, {
    useErrorBoundary: true,
  });

  const { mutateAsync: uploadDocument, progress } = useUploadCustomerDocumentCollectionDocument();
  const { mutateAsync: finishUpload } = useFinishCustomerDocumentCollection();

  const { beginUpload, subjects, state } = useSequentialDocumentCollectionFileUpload();

  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));

  const stepper = useStepper<DocumentCollectionStepper>({
    privacy: {
      containerSize: 'md',
      title: 'Document Collection',
      nextButtonText: 'Continue',
    },
    upload: {
      containerSize: 'lg',
      title: 'Document Collection',
      nextButtonText: 'Send Documents',
    },
    finish: {
      containerSize: 'md',
      title: 'Uploading Files',
      nextButtonText: '',
    },
  });

  const {
    handleSubmit: privacySubmit,
    control: privacyControl,
    formState: { errors: privacyErrors },
  } = useForm<DocumentCollectionPrivacyFormSchema>({
    resolver: zodResolver(documentCollectionPrivacyFormSchema),
    mode: 'onBlur',
    defaultValues: {
      isPrivacyAccepted: false,
    },
  });

  const {
    control: uploadControl,
    setValue: uploadSetValue,
    reset: uploadReset,
    handleSubmit: uploadSubmit,
  } = useForm<DocumentCollectionUploadFormSchema>({
    resolver: zodResolver(documentCollectionUploadFormSchema),
    mode: 'onBlur',
    defaultValues: {
      files: [],
    },
  });

  const files = useWatch({
    control: uploadControl,
    name: 'files',
  });

  const isPrivacyAccepted = useWatch({
    control: privacyControl,
    name: 'isPrivacyAccepted',
  });

  const isTermsAccepted = useMemo(
    () => isPrivacyAccepted || documentCollectionRequest?.subjects.filter((s) => !s.isForBusiness).length === 0,
    [isPrivacyAccepted, documentCollectionRequest]
  );

  const isNextButtonDisabled = useMemo(() => {
    if (stepper.isCurrent('upload')) {
      return !files.some((file) => file.file.size < DOCUMENT_UPLOAD_MAX_FILE_SIZE);
    }

    return false;
  }, [stepper, files]);

  const documentCollectionRequestId = useMemo(
    () => (documentCollectionRequest?.id ? `${documentCollectionRequest.id}` : ''),
    [documentCollectionRequest]
  );

  const scrollRef = useRef<HTMLDivElement>(null);
  const scrollToBottom = useCallback(
    () => setTimeout(() => scrollRef.current?.scrollIntoView({ behavior: 'smooth' }), 50),
    [scrollRef]
  );

  const handleNextStep = useCallback(() => {
    if (stepper.isCurrent('privacy')) {
      privacySubmit(
        () => stepper.goTo('upload'),
        (errors) => console.error(errors)
      )();
    }

    if (stepper.isCurrent('upload')) {
      uploadSubmit(
        (data) => {
          beginUpload({
            onUpload: async (fileData: FileRequestData) => {
              await uploadDocument({
                application,
                documentCollectionRequest: documentCollectionRequestId,
                ...fileData,
              });
            },
            onFinishUpload: () =>
              finishUpload({
                application,
                documentCollectionRequest: documentCollectionRequestId,
              }),
            isTermsAccepted,
            files: data.files.filter((file) => file.file.size < DOCUMENT_UPLOAD_MAX_FILE_SIZE),
            onProgress: scrollToBottom,
          });
          stepper.goTo('finish');
        },
        (errors) => console.error(errors)
      )();
    }
  }, [
    stepper,
    privacySubmit,
    uploadSubmit,
    beginUpload,
    isTermsAccepted,
    scrollToBottom,
    uploadDocument,
    application,
    documentCollectionRequestId,
    finishUpload,
  ]);

  const handleReselectFiles = useCallback(() => {
    uploadReset();
    stepper.goTo('upload');
  }, [stepper, uploadReset]);

  // We need to skip the first step depending on the result of the document
  // collection data request.
  useEffect(() => {
    if (
      stepper.isCurrent('privacy') &&
      documentCollectionRequest?.subjects.filter((s) => !s.isForBusiness).length === 0
    ) {
      stepper.goTo('upload');
    }
  }, [stepper, documentCollectionRequest]);

  return (
    <PageContainer size={stepper.current.containerSize} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <Typography variant={'h2'}>Document Collection</Typography>
      </PageHeader>

      <PageContent isLoading={!isSuccess}>
        {stepper.isCurrent('privacy') && (
          <DocumentCollectionPrivacy
            individuals={documentCollectionRequest?.subjects.filter((s) => !s.isForBusiness) || []}
            control={privacyControl}
            errors={privacyErrors}
          />
        )}

        {stepper.isCurrent('upload') && (
          <DocumentCollectionUpload
            subjects={documentCollectionRequest?.subjects || []}
            setValue={uploadSetValue}
            control={uploadControl}
          />
        )}

        {stepper.isCurrent('finish') && (
          <DocumentCollectionFinish
            application={application}
            subjects={subjects}
            onReselectFiles={handleReselectFiles}
            progress={progress}
            state={state}
            scrollRef={scrollRef}
          />
        )}
      </PageContent>

      {!!stepper.current.nextButtonText.length && (
        <PageActions
          isFullWidth={isMobile}
          primaryAction={{
            text: stepper.current.nextButtonText,
            onClick: handleNextStep,
            buttonProps: {
              disabled: isNextButtonDisabled,
            },
          }}
        />
      )}
    </PageContainer>
  );
};

export default ViewDocumentCollectionRequest;
