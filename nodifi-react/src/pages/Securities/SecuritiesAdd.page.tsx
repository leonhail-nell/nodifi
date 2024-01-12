import {
  AccordionSelectorItem,
  DeleteDialog,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SecuritiesEditForm,
  SecuritiesTypeSelector,
  TypeSelectorValue,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { PurchaseParentKind } from '@/types';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { getKindById } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from './SecuritiesEditForm.schema';

export const SecuritiesAdd = () => {
  const { application } = useParams();
  const [kind, setKind] = useState<App.Data.KindData>();
  const [parentKindId, setParentKindId] = useState<PurchaseParentKind>(NodifiEnumKindsPurchase.MotorVehicle);
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const { application: applicationId } = useParams();
  const navigate = useNavigate();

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

  const handleTypeSelected = useCallback(
    (item: AccordionSelectorItem<TypeSelectorValue>) => {
      methods.setValue('kind', item.value.kind);
      methods.setValue('parentKindId', item.value.parentKind);

      setKind({
        id: item.value.kind,
        name: getKindById(NodifiEnumKindsPurchase, item.value.kind).name,
      });

      setParentKindId(item.value.parentKind as PurchaseParentKind);
    },
    [methods]
  );

  const handleBack = () => {
    navigate(`/securities/${applicationId}`);
  };

  console.log(methods.getValues('parentKindId'));

  return (
    <>
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this security from the application?"
        onDelete={() => {
          // perform delete here
          close();
        }}
        onClose={() => close()}
        onCancel={() => close()}
      />

      <PageContainer size={methods.getValues('parentKindId') ? 'lg' : 'sm'}>
        <PageHeader>
          <PageTitle title="Security Details" subtitle={kind?.name}></PageTitle>
        </PageHeader>

        <PageContent>
          {!kind ? (
            <SecuritiesTypeSelector onSelected={handleTypeSelected} />
          ) : (
            <FormProvider {...methods}>
              <SecuritiesEditForm parentKindId={parentKindId} kindId={kind.id} />
            </FormProvider>
          )}
        </PageContent>

        {!!kind && (
          <PageActions
            primaryAction={{ text: 'Save', onClick: methods.handleSubmit((data) => console.log(data, application)) }}
            secondaryAction={{ text: 'Back', onClick: handleBack }}
            tertiaryAction={{
              text: 'Delete',
              onClick: open,
              buttonProps: {
                variant: 'text',
                color: 'error',
              },
              icon: Delete,
            }}
          />
        )}
      </PageContainer>
    </>
  );
};
