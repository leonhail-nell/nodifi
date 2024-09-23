import {
  DeleteDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SecuritiesEditForm,
} from '@/components';
import { Modal } from '@/constants';
import { useDeleteSecurity, useGetSecurity, useModal, useUpdateSecurity } from '@/hooks';
import { useNotifications } from '@/providers';
import { SecuritiesEditFormSchemaType, securitiesEditFormSchema } from '@/schemas';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { getKindById } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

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
    ...(isSecuritySuccess && { values: securityData }),
    mode: 'onBlur',
  });

  const { handleSubmit } = methods;

  const handleDelete = useCallback(() => {
    if (!application || !security) return;

    deleteSecurity(
      { application, security },
      {
        onSuccess: () => navigate('../'),
        onError: () => addNotification({ title: 'Failed to delete security', severity: 'error' }),
      }
    );
  }, [application, deleteSecurity, addNotification, navigate, security]);

  const handleSave = useCallback(() => {
    if (!security) return;

    handleSubmit(
      (data) => {
        updateSecurity(
          { application, security, data },
          {
            onSuccess: () => navigate('../'),
            onError: () => addNotification({ title: 'Failed to save security', severity: 'error' }),
          }
        );
      },
      (errors) => console.log('Errors: ', errors)
    )();
  }, [addNotification, handleSubmit, navigate, updateSecurity, security, application]);

  if (isSecurityFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <NavigationBack label="Securities" to={'../'} />
        <PageTitle
          title="Security Details"
          subtitle={getKindById(NodifiEnumKindsPurchase, securityData?.kindId).name}
        ></PageTitle>
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <SecuritiesEditForm parentKindId={securityData?.parentKindId} kindId={securityData?.kindId} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            disabled: !!isUpdatingSecurity,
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
      />

      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this security from the application?"
        onDelete={handleDelete}
        onClose={() => close()}
        onCancel={() => close()}
      />
    </PageContainer>
  );
};
