import {
  AddBusiness as AddBusinessBlock,
  CommercialEntitySchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useExistingBusinesses } from '@/hooks';
import { useAddBusiness } from '@/hooks/CommercialLending/Discovery/useAddBusiness';
import { useNotifications } from '@/providers';
import { NodifiEnumKindsPart } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router-dom';
import { commercialEntityFormSchema } from '../../../components/Blocks/CommercialLending/Enquiry/CommercialEntity/CommercialEntityForm.schema';

export const AddBusiness = () => {
  const { application, structure, node } = useParams();
  const navigate = useNavigate();
  const location: Location<{ partKind: App.Data.KindData } | undefined> = useLocation();
  const addBusiness = useAddBusiness();
  const notifications = useNotifications();
  const existingBusinesses = useExistingBusinesses(application, node);

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: {
      id: '',
      entityType: undefined,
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
      selectExisting: false,
    },
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onChange',
  });
  const { handleSubmit } = methods;

  const handleSuccess = useCallback(() => {
    navigate(`../${structure}`);
  }, [navigate, structure]);

  const handleError = useCallback(() => {
    notifications.addNotification({
      description: 'Failed to add business node',
      severity: 'error',
    });
  }, [notifications]);

  const addExistingBusiness = async (data: CommercialEntitySchemaType) => {
    addBusiness.mutate(
      {
        application,
        node,
        data: {
          businessId: data.id,
          kindId: data.entityType ?? '',
          partKindId: location.state?.partKind.id,
          selectExisting: true,
        },
      },
      {
        onSuccess: handleSuccess,
        onError: handleError,
      }
    );
  };

  const addNewBusiness = async (data: CommercialEntitySchemaType) => {
    addBusiness.mutate(
      {
        application,
        node,
        data: {
          ...data,
          selectExisting: false,
          kindId: data.entityType ?? '',
          partKindId: location.state?.partKind.id,
        },
      },
      {
        onSuccess: handleSuccess,
        onError: handleError,
      }
    );
  };

  const handleAdd = () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingBusiness(data);
        } else {
          addNewBusiness(data);
        }
      },
      // TODO: Remove errors after integration.
      (errors) => console.log('Add Business Errors:', errors)
    )();
  };

  const pageTitle =
    location.state?.partKind.id === NodifiEnumKindsPart.Partner ||
    location.state?.partKind.id === NodifiEnumKindsPart.BeneficialOwner
      ? `Add ${location.state?.partKind.name} (Business)`
      : `Add ${location.state?.partKind.name}`;

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <Link to={`../${structure}`}>
          <NavigationBack label="Discovery" />
        </Link>

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent paddingX={2}>
        <FormProvider {...methods}>
          <AddBusinessBlock
            existingBusinessOptions={existingBusinesses.data}
            isTrust={location.state?.partKind.id === NodifiEnumKindsPart.Trustee}
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: addBusiness.isLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(`../${structure}`),
        }}
      />
    </PageContainer>
  );
};
