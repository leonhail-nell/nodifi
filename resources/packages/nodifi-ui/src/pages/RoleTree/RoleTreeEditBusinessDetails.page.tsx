import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AbnLookupDrawer,
  CommercialEntityForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../components';
import { AbnLookupDrawerProps } from '../../components/AbnLookup/AbnLookupDrawer.component';
import { EquifaxBusinessReportDrawer } from '../../components/Equifax/EquifaxBusinessReportDrawer.component';
import { Modal } from '../../constants';
import { useBusiness, useCurrentUser, useModal, useNode, useUpdateBusiness } from '../../hooks';
import { useNotifications } from '../../providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '../../schemas';
import { EquifaxThemeProvider } from '../../themes';
import { ApplicationFormNavigationButtonProps } from '../../types';

type RoleTreeEditBusinessDetailsProps = {
  nextButtonProps: ApplicationFormNavigationButtonProps;
};

export const RoleTreeEditBusinessDetails = ({ nextButtonProps }: RoleTreeEditBusinessDetailsProps) => {
  const navigate = useNavigate();
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const { addNotification } = useNotifications();
  const { mutate: updateBusiness } = useUpdateBusiness({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved business details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save business details' }),
  });
  const { data: business, isSuccess, isFetching } = useBusiness(application, node.data?.entity.id);
  const { data: currentUser } = useCurrentUser();

  const methods = useForm<CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: {
      selectExisting: false,
      id: '',
      entityType: undefined,
      trustType: null,
      abn: '',
      acn: '',
      legalEntityName: '',
      businessName: '',
      industry: null,
      address: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: undefined,
      },
      website: '',
      abnRegistrationDate: null,
      gstRegistrationDate: null,
      businessNotes: '',
    },
    mode: 'onBlur',
    ...(isSuccess ? { values: business } : {}),
  });
  const {
    handleSubmit,
    setValue,
    formState: { isValid, isDirty },
    control,
  } = methods;

  const [open, close] = useModal(Modal.SearchAbnDrawer);
  const [openEquifax] = useModal(Modal.EquifaxBusinessReportDrawer);

  const [legalEntityName, businessName, abn, acn] = useWatch({
    control,
    name: ['legalEntityName', 'businessName', 'abn', 'acn'],
  });

  const handleSave = useCallback(() => {
    if (!isDirty) {
      return;
    }

    handleSubmit(
      (data) => {
        updateBusiness({
          application,
          business: node.data?.entity.id,
          data,
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [isDirty, handleSubmit, updateBusiness, application, node.data?.entity.id]);

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('abn', selected.abn ?? '');
      setValue('abnRegistrationDate', selected.abnRegistered ? new Date(selected.abnRegistered) : null);
      setValue('gstRegistrationDate', selected.gstRegistered ? new Date(selected.gstRegistered) : null);
      setValue('legalEntityName', selected.legalEntityName ?? '');
      setValue('acn', selected?.acn ?? '');
      close();
    },
    [close, setValue]
  );

  const hasAvailableReports = useMemo(() => {
    return (business?.availableReports?.length ?? 0) > 0 && currentUser?.user?.features?.equifaxForApplications;
  }, [business?.availableReports?.length, currentUser?.user?.features?.equifaxForApplications]);

  const businessActionsMap = useMemo(
    () => [
      ...(hasAvailableReports
        ? [
            {
              label: 'Equifax Reports',
              onClick: openEquifax,
            },
          ]
        : []),
    ],
    [hasAvailableReports, openEquifax]
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <EquifaxThemeProvider>
          <PageTitle title={'Edit Business Details'} actions={businessActionsMap} />
        </EquifaxThemeProvider>
      </PageHeader>

      <UnsavedChangesDialog shouldBlock={!isValid} onNavigate={handleSave} />

      <PageContent>
        <PageLoader isLoading={!!isFetching} />

        <FormProvider {...methods}>
          <CommercialEntityForm onClickSearch={open} />
        </FormProvider>
      </PageContent>

      <AbnLookupDrawer onSelected={handleSelectAbn} />

      {hasAvailableReports && (
        <EquifaxBusinessReportDrawer
          application={application}
          availableProducts={business?.availableReports ?? []}
          businessData={{ legalEntityName, businessName, abn, acn }}
        />
      )}

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(nextButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
