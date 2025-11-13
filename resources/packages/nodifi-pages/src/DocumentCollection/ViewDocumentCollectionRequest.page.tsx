import { zodResolver } from '@hookform/resolvers/zod';
import { Typography, useMediaQuery } from '@mui/material';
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
  PageTitleMeta,
  useDocumentCollectionClientExperienceDetails,
  useFinishDocumentCollection,
  useSequentialDocumentCollectionFileUpload,
  useStepper,
  useUploadDocumentCollectionDocument,
  useValidatedParams,
} from '@nodifi/ui';
import { FileRequestData } from '@nodifi/ui/src/hooks/DocumentCollection/useSequentialDocumentCollectionFileUpload';
import { useCallback, useEffect, useMemo, useRef } from 'react';
import { useForm, useWatch } from 'react-hook-form';

const ViewDocumentCollectionRequest = () => {
  const { hashId } = useValidatedParams('hashId');
  const { data, isSuccess } = useDocumentCollectionClientExperienceDetails(hashId, {
    useErrorBoundary: true,
  });

  const { mutateAsync: uploadDocument, progress } = useUploadDocumentCollectionDocument();
  const { mutateAsync: finishUpload } = useFinishDocumentCollection();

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
      containerSize: 'xs',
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
    () => isPrivacyAccepted || data?.existingRequest.subjects.filter((s) => !s.isForBusiness).length === 0,
    [isPrivacyAccepted, data]
  );

  const isNextButtonDisabled = useMemo(() => {
    if (stepper.isCurrent('upload')) {
      return !files.some((file) => file.file.size < DOCUMENT_UPLOAD_MAX_FILE_SIZE);
    }

    return false;
  }, [stepper, files]);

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
                hashId,
                ...fileData,
              });
            },
            onFinishUpload: () => finishUpload({ hashId }),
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
    hashId,
    finishUpload,
  ]);

  const handleReselectFiles = useCallback(() => {
    uploadReset();
    stepper.goTo('upload');
  }, [stepper, uploadReset]);

  // We need to skip the first step depending on the result of the document
  // collection data request.
  useEffect(() => {
    if (stepper.isCurrent('privacy') && data?.existingRequest.subjects.filter((s) => !s.isForBusiness).length === 0) {
      stepper.goTo('upload');
    }
  }, [stepper, data]);

  if (!isSuccess) {
    return;
  }

  return (
    <PageContainer
      disableGutters
      size={stepper.current.containerSize}
      sx={{
        flexGrow: 1,
        my: state === 'finished' ? 'auto' : '0',
      }}
    >
      <PageTitleMeta showAppName={false}>
        <title>{`Document Collection | ${data.groupName}`}</title>
      </PageTitleMeta>

      {state !== 'finished' && (
        <PageHeader px={2}>
          <Typography variant="h2" mt={0} mb={0}>
            {stepper.current.title}
          </Typography>
        </PageHeader>
      )}

      <PageContent pb={0} px={2}>
        {stepper.isCurrent('privacy') && (
          <DocumentCollectionPrivacy
            individuals={data.existingRequest.subjects.filter((s) => !s.isForBusiness)}
            control={privacyControl}
            errors={privacyErrors}
          />
        )}

        {stepper.isCurrent('upload') && (
          <DocumentCollectionUpload
            subjects={data.existingRequest.subjects}
            setValue={uploadSetValue}
            control={uploadControl}
          />
        )}

        {stepper.isCurrent('finish') && (
          <DocumentCollectionFinish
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
