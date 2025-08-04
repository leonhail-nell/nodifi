import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AccordionSelectorItem,
  EquifaxEnableIntegrationDrawer,
  EquifaxPPSRDrawer,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SecuritiesEditForm,
  SecuritiesTypeSelector,
  TypeSelectorValue,
} from '../../../components';
import { Modal } from '../../../constants';
import { useAddSecurity, useCheckPpsrAccess, useEquifaxIntegration } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from '../../../schemas';
import { EquifaxThemeProvider } from '../../../themes';
import { PurchaseParentKind } from '../../../types';
import { getKindById } from '../../../utils';

export const AddSecurity = () => {
  const { application } = useParams();
  const { mutate: addSecurity, isLoading: isAddingSecurity } = useAddSecurity();
  const { addNotification } = useNotifications();
  const [kind, setKind] = useState<App.Data.KindData>();
  const [parentKindId, setParentKindId] = useState<PurchaseParentKind>();
  const navigate = useNavigate();
  const { handleOpenEquifaxDrawer, showEquifaxButton } = useEquifaxIntegration(Modal.EquifaxPPSRDrawer);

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
                  title: 'Successfully asset added',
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
        <NavigationBack label="Purchases" to={'../'} />

        <EquifaxThemeProvider>
          <PageTitle
            title={kind?.id ? 'Asset Details' : 'Add Asset'}
            subtitle={kind?.id ? t(`kinds:${kind.id}`) : ''}
            actions={securityActionsMap}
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
