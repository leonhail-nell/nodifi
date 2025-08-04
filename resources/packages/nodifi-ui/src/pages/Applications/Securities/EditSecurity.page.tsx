import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import { t } from '@nodifi/i18n';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DeleteDialog,
  EquifaxEnableIntegrationDrawer,
  EquifaxPPSRDrawer,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SecuritiesEditForm,
} from '../../../components';
import { Modal } from '../../../constants';
import {
  useCheckPpsrAccess,
  useDeleteSecurity,
  useEquifaxIntegration,
  useGetSecurity,
  useModal,
  useUpdateSecurity,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from '../../../schemas';
import { EquifaxThemeProvider } from '../../../themes';

export const EditSecurity = () => {
  const { application, security } = useParams();
  const {
    data: securityData,
    isFetching: isSecurityFetching,
    isSuccess: isSecuritySuccess,
  } = useGetSecurity(application, security);
  const { mutate: updateSecurity, isLoading: isUpdatingSecurity } = useUpdateSecurity();
  const { mutate: deleteSecurity, isLoading: isDeletingSecurity } = useDeleteSecurity();
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const { handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(Modal.EquifaxPPSRDrawer);

  const navigate = useNavigate();

  const methods = useForm<SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: {
      kindId: '',
      parentKindId: undefined,
      vendorDetails: {
        vendorFound: undefined,
        vendorType: undefined,
        vendorBusiness: '',
        name: '',
        phone: '',
        email: '',
        vendorAddress: {
          placeId: '',
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: '',
        },
      },
      securityDetails: {
        condition: undefined,
        yearOfManufacture: '',
        make: '',
        model: '',
        variant: '',
      },
      purchasePrice: {
        purchasePrice: '',
        cashDeposit: '',
        tradeInAmount: '',
        tradeInDescription: '',
        payoutAmount: '',
        payoutTo: '',
      },
      additionalInformation: {
        nvic: '',
        vin: '',
        serialNumber: '',
        engineNumber: '',
        hin: '',
        registrationNumber: '',
        registrationState: null,
        buildDate: undefined,
        complianceDate: undefined,
        colour: '',
        bodyType: null,
        transmission: null,
        odometer: '',
        hours: '',
        fuelType: null,
      },
    },
    ...(isSecuritySuccess && { values: securityData }),
    mode: 'onBlur',
  });

  const { handleSubmit, watch } = methods;

  const { vin, hin, serialNumber, engineNumber } = watch('additionalInformation');

  const { accessPpsrReports, collateralClass, identifierType, identifier } = useCheckPpsrAccess({
    kind: securityData?.kindId,
    vin,
    hin,
    serialNumber,
    engineNumber,
  });

  const securityActionsMap = useMemo(
    () => [
      ...(collateralClass && showEquifaxButton
        ? [
            {
              label: 'Equifax PPSR',
              onClick: handleOpenEquifaxDrawer,
            },
          ]
        : []),
    ],
    [collateralClass, handleOpenEquifaxDrawer, showEquifaxButton]
  );

  const handleDelete = useCallback(() => {
    if (!application || !security) return;

    deleteSecurity(
      { application, security },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully asset deleted', severity: 'success' });
          navigate('../');
        },
        onError: () => addNotification({ title: 'Failed to delete asset', severity: 'error' }),
      }
    );
  }, [application, deleteSecurity, addNotification, navigate, security]);

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!security) return;

      handleSubmit(
        (data) => {
          updateSecurity(
            { application, security, data },
            {
              onSuccess: () => {
                addNotification({ title: 'Successfully asset updated', severity: 'success' });

                if (resetForm) {
                  navigate('../create');
                } else {
                  navigate('../');
                }
              },
              onError: () => addNotification({ title: 'Failed to save asset', severity: 'error' }),
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, handleSubmit, navigate, updateSecurity, security, application]
  );

  if (isSecurityFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false} size={'xl'}>
      <PageHeader>
        <NavigationBack label="Purchases" to={'../'} />

        <EquifaxThemeProvider>
          <PageTitle title="Asset Details" subtitle={t(`kinds:${securityData?.kindId}`)} actions={securityActionsMap} />
        </EquifaxThemeProvider>
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <SecuritiesEditForm parentKindId={securityData?.parentKindId} kindId={securityData?.kindId} />
        </FormProvider>
      </PageContent>

      {accessPpsrReports && collateralClass && (
        <EquifaxPPSRDrawer
          application={application}
          collateralClass={collateralClass}
          identifier={identifier}
          identifierType={identifierType}
        />
      )}
      <EquifaxEnableIntegrationDrawer />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => handleSave({ resetForm: false }),
          buttonProps: {
            loading: isUpdatingSecurity,
          },
        }}
        secondaryAction={{ text: 'Cancel', onClick: () => navigate('../') }}
        tertiaryAction={{
          text: 'Delete',
          onClick: open,
          buttonProps: {
            variant: 'text',
            color: 'error',
            disabled: !!isDeletingSecurity,
          },
          icon: Delete,
        }}
        quaternaryAction={{
          text: 'Save & New',
          onClick: () => handleSave({ resetForm: true }),
          buttonProps: {
            loading: isUpdatingSecurity,
          },
        }}
      />

      <DeleteDialog
        title="Delete Asset"
        open={!!isOpen}
        description="Are you sure you want to delete this asset from the application?"
        isLoading={isDeletingSecurity}
        onDelete={handleDelete}
        onClose={() => close()}
        onCancel={() => close()}
      />
    </PageContainer>
  );
};
export default EditSecurity;
