import {
  AccordionSelectorItem,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SecuritiesEditForm,
  SecuritiesTypeSelector,
  TypeSelectorValue,
} from '@/components';
import { useAddSecurity } from '@/hooks';
import { useNotifications } from '@/providers';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from '@/schemas';
import { PurchaseParentKind } from '@/types';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { getKindById } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AddSecurity = () => {
  const { application } = useParams();
  const { mutate: addSecurity, isLoading: isAddingSecurity } = useAddSecurity();
  const { addNotification } = useNotifications();
  const [kind, setKind] = useState<App.Data.KindData>();
  const [parentKindId, setParentKindId] = useState<PurchaseParentKind>();
  const navigate = useNavigate();

  const methods = useForm<SecuritiesEditFormSchemaType, SecuritiesEditFormSchemaType>({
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
        nvic: '',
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
        registrationState: undefined,
        buildDate: undefined,
        complianceDate: undefined,
        colour: '',
        bodyType: undefined,
        transmission: undefined,
        odometer: '',
        hours: '',
        fuelType: undefined,
      },
    },
    mode: 'onBlur',
  });

  const { handleSubmit, setValue } = methods;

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

  const handleSave = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) => {
        addSecurity(
          { application, data },
          {
            onSuccess: () => navigate('../'),
            onError: () =>
              addNotification({
                title: 'Failed to add security',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.log('Errors: ', errors)
    )();
  }, [addNotification, addSecurity, application, navigate, handleSubmit]);

  return (
    <PageContainer size={parentKindId ? 'xl' : 'sm'}>
      <PageHeader>
        <NavigationBack label="Securities" to={'../'} />

        <PageTitle title="Security Details" subtitle={kind?.id ? t(`kinds:${kind.id}`) : ''}></PageTitle>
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

      {!!parentKindId && (
        <>
          <PageActions
            primaryAction={{
              text: 'Save',
              onClick: handleSave,
              buttonProps: {
                disabled: !!isAddingSecurity,
              },
            }}
            secondaryAction={{ text: 'Cancel', onClick: () => navigate('../') }}
          />
        </>
      )}
    </PageContainer>
  );
};
