import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  CommercialEntityForm,
  EquifaxEnableIntegrationDrawer,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../components';
import { EquifaxBusinessReportDrawer } from '../../components/Equifax/EquifaxBusinessReportDrawer.component';
import { Modal } from '../../constants';
import { useBusiness, useEquifaxIntegration, useNode, useUpdateBusiness } from '../../hooks';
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

  const { hasEquifaxAccess, handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(
    Modal.EquifaxBusinessReportDrawer
  );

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
    formState: { isValid, isDirty },
    control,
  } = methods;

  const [legalEntityName, businessName, abn, acn] = useWatch({
    control,
    name: ['legalEntityName', 'businessName', 'abn', 'acn'],
  });

  const handleSave = useCallback(() => {
    if (!isDirty || !application) {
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

  const businessActionsMap = useMemo(
    () =>
      showEquifaxButton
        ? [
            {
              label: 'Equifax Reports',
              onClick: handleOpenEquifaxDrawer,
            },
          ]
        : [],
    [handleOpenEquifaxDrawer, showEquifaxButton]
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
          <CommercialEntityForm enableSearch />
        </FormProvider>
      </PageContent>

      {hasEquifaxAccess && (
        <EquifaxBusinessReportDrawer
          application={application}
          availableProducts={business?.availableReports ?? []}
          businessData={{ legalEntityName, businessName, abn, acn }}
        />
      )}
      <EquifaxEnableIntegrationDrawer />

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(nextButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
export default RoleTreeEditBusinessDetails;
