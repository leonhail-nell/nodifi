import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import {
  AccordionSelectorItem,
  ActionButtons,
  EquifaxEnableIntegrationDrawer,
  EquifaxPPSRDrawer,
  EquifaxThemeProvider,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  PurchaseParentKind,
  SecuritiesEditForm,
  SecuritiesEditFormSchemaType,
  SecuritiesTypeSelector,
  SecurityFormDefaults,
  TypeSelectorValue,
  securitiesEditFormSchema,
  useAddSecurity,
  useCheckPpsrAccess,
  useEquifaxIntegration,
  useNotifications,
} from '@nodifi/ui';
import { getKindById, handleChangeSearchTerm } from '@nodifi/utils';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const AddSecurity = () => {
  const { application } = useParams();
  const { mutate: addSecurity, isPending: isAddingSecurity } = useAddSecurity();
  const { addNotification } = useNotifications();
  const [kind, setKind] = useState<App.Data.KindData>();
  const [parentKindId, setParentKindId] = useState<PurchaseParentKind>();
  const navigate = useNavigate();
  const { handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(Modal.EquifaxPPSRDrawer);

  const methods = useForm<SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: SecurityFormDefaults,
    mode: 'onBlur',
  });

  const { handleSubmit, setValue, reset, watch } = methods;
  const { vin, hin, serialNumber, engineNumber } = watch('additionalInformation');

  const { accessPpsrReports, collateralClass, identifierType, identifier } = useCheckPpsrAccess({
    kind: kind?.id,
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
        disabled: true,
        tooltip: 'Save purchase to enable Equifax',
        onClick: handleOpenEquifaxDrawer,
      });
    }

    return actions;
  }, [collateralClass, handleOpenEquifaxDrawer, showEquifaxButton]);

  const handleTypeSelected = useCallback(
    (item: AccordionSelectorItem<TypeSelectorValue>) => {
      setValue('kindId', item.value.kind);
      setValue('parentKindId', item.value.parentKind);

      setKind({
        id: item.value.kind,
        name: getKindById(NodifiEnumKindsPurchase, item.value.kind).name,
      });
      setParentKindId(item.value.parentKind);
    },
    [setValue]
  );

  const handleSave = useCallback(
    ({ resetForm }: { resetForm: boolean }) => {
      if (!application) return;

      handleSubmit(
        (data) => {
          addSecurity(
            { application, data },
            {
              onSuccess: () => {
                addNotification({
                  title: 'Successfully added asset',
                  severity: 'success',
                });

                if (resetForm) {
                  reset();
                  setKind(undefined);
                  setParentKindId(undefined);
                } else {
                  navigate('../');
                }
              },
              onError: () =>
                addNotification({
                  title: 'Failed to add asset',
                  severity: 'error',
                }),
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [addNotification, addSecurity, application, navigate, handleSubmit, reset, setKind, setParentKindId]
  );

  return (
    <PageContainer disableGutters={false} size={parentKindId ? 'xl' : 'sm'}>
      <PageHeader>
        <EquifaxThemeProvider>
          <PageTitle
            startAdornment={<NavigationBack label="Purchases" to={'../'} />}
            title={kind?.id ? 'Asset Details' : 'Add Asset'}
            subtitle={kind?.id ? t(`kinds:${kind.id}`) : ''}
            endAdornment={<PageTitleActionButtons actions={pageActions} />}
          />
        </EquifaxThemeProvider>
      </PageHeader>

      <PageContent>
        {!parentKindId ? (
          <SecuritiesTypeSelector onSelected={handleTypeSelected} />
        ) : (
          <FormProvider {...methods}>
            <SecuritiesEditForm parentKindId={parentKindId} kindId={kind?.id} />
          </FormProvider>
        )}
      </PageContent>

      {accessPpsrReports && collateralClass && (
        <EquifaxPPSRDrawer
          application={application}
          collateralClass={collateralClass}
          identifier={identifier}
          identifierType={identifierType}
          onChangeSearchTerm={(value) => handleChangeSearchTerm({ setValue, collateralClass, value })}
        />
      )}
      <EquifaxEnableIntegrationDrawer />

      {!!parentKindId && (
        <>
          <PageActions
            primaryAction={{
              text: 'Save',
              onClick: () => handleSave({ resetForm: false }),
              buttonProps: {
                loading: isAddingSecurity,
              },
            }}
            secondaryAction={{ text: 'Cancel', onClick: () => navigate('../') }}
            quaternaryAction={{
              text: 'Save & New',
              onClick: () => handleSave({ resetForm: true }),
              buttonProps: {
                loading: isAddingSecurity,
              },
            }}
          />
        </>
      )}
    </PageContainer>
  );
};

export default AddSecurity;
