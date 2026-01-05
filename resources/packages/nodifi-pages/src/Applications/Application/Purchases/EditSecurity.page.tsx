import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import { t } from '@nodifi/i18n';
import {
  ActionButtons,
  DeleteDialog,
  EquifaxEnableIntegrationDrawer,
  EquifaxPPSRDrawer,
  EquifaxThemeProvider,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  SecuritiesEditForm,
  SecuritiesEditFormSchemaType,
  SecurityFormDefaults,
  securitiesEditFormSchema,
  useCheckPpsrAccess,
  useDeleteSecurity,
  useEquifaxIntegration,
  useGetSecurity,
  useModal,
  useNotifications,
  useUpdateSecurity,
} from '@nodifi/ui';
import { handleChangeSearchTerm } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const EditSecurity = () => {
  const { application, security } = useParams();
  const {
    data: securityData,
    isFetching: isSecurityFetching,
    isSuccess: isSecuritySuccess,
  } = useGetSecurity(application, security);
  const { mutate: updateSecurity, isPending: isUpdatingSecurity } = useUpdateSecurity();
  const { mutate: deleteSecurity, isPending: isDeletingSecurity } = useDeleteSecurity();
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const { handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(Modal.EquifaxPPSRDrawer);

  const navigate = useNavigate();

  const methods = useForm<SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: SecurityFormDefaults,
    ...(isSecuritySuccess && { values: securityData }),
    mode: 'onBlur',
  });

  const { handleSubmit, watch, setValue } = methods;

  const { vin, hin, serialNumber, engineNumber } = watch('additionalInformation');

  const { accessPpsrReports, collateralClass, identifierType, identifier } = useCheckPpsrAccess({
    kind: securityData?.kindId,
    vin,
    hin,
    serialNumber,
    engineNumber,
  });

  const pageActions = useMemo(() => {
    const actions: ActionButtons[] = [];

    if (collateralClass && showEquifaxButton) {
      actions.push({
        label: 'Equifax PPSR',
        disabled: !security,
        tooltip: !security ? 'Save purchase to enable Equifax' : '',
        onClick: handleOpenEquifaxDrawer,
      });
    }

    return actions;
  }, [collateralClass, handleOpenEquifaxDrawer, showEquifaxButton, security]);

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
                addNotification({ title: 'Successfully updated asset', severity: 'success' });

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
        <EquifaxThemeProvider>
          <PageTitle
            startAdornment={<NavigationBack label="Purchases" to={'../'} />}
            title="Asset Details"
            subtitle={t(`kinds:${securityData?.kindId}`)}
            endAdornment={<PageTitleActionButtons actions={pageActions} />}
          />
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
          purchase={security}
          collateralClass={collateralClass}
          identifier={identifier}
          identifierType={identifierType}
          onChangeSearchTerm={(value) => handleChangeSearchTerm({ setValue, collateralClass, value })}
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
