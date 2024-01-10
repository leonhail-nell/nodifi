import {
  AccordionSelectorItem,
  ActionBar,
  PageContainer,
  PageTitle,
  SecuritiesEditForm,
  SecuritiesTypeSelector,
  TypeSelectorValue,
} from '@/components';
import { PurchaseParentKind } from '@/types';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { getKindById } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from './SecuritiesEditForm.schema';

export const SecuritiesAdd = () => {
  const { application } = useParams();
  const [kind, setKind] = useState<App.Data.KindData>();
  const [parentKindId, setParentKindId] = useState<PurchaseParentKind>(NodifiEnumKindsPurchase.MotorVehicle);

  const methods = useForm<SecuritiesEditFormSchemaType, SecuritiesEditFormSchemaType>({
    resolver: zodResolver(securitiesEditFormSchema),
    defaultValues: {
      kind: undefined,
      parentKindId: undefined,
      vendorDetails: {
        vendorFound: undefined,
        name: '',
        phone: '',
        email: '',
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
    mode: 'onChange',
  });

  const handleTypeSelected = useCallback((item: AccordionSelectorItem<TypeSelectorValue>) => {
    setKind({
      id: item.value.kind,
      name: getKindById(NodifiEnumKindsPurchase, item.value.kind).name,
    });

    setParentKindId(item.value.parentKind as PurchaseParentKind);
  }, []);

  return (
    <PageContainer halfWidth={!methods.getValues('parentKindId')}>
      <PageTitle title="Security Details" subtitle={kind?.name}></PageTitle>

      {!kind ? (
        <SecuritiesTypeSelector onSelected={handleTypeSelected} />
      ) : (
        <FormProvider {...methods}>
          <SecuritiesEditForm parentKindId={parentKindId} kindId={kind?.id} />

          <ActionBar
            primaryAction={{ text: 'Save', onClick: methods.handleSubmit((data) => console.log(data, application)) }}
            secondaryAction={{ text: 'Back', onClick: methods.handleSubmit((data) => console.log(data)) }}
            tertiaryAction={{
              text: 'Delete',
              onClick: methods.handleSubmit((data) => console.log(data)),
              buttonProps: {
                variant: 'text',
                color: 'error',
              },
              icon: Delete,
            }}
          />
        </FormProvider>
      )}
    </PageContainer>
  );
};
