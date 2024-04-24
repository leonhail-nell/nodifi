import {
  AddBusiness as AddBusinessBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useAddSpv, useExistingBusinesses } from '@/hooks';
import { useNotifications } from '@/providers';
import { NodifiEnumKindsPart } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  CommercialEntitySchemaType,
  commercialEntityFormSchema,
} from '../../../components/Blocks/CommercialLending/Enquiry/CommercialEntity/CommercialEntityForm.schema';

export const AddSpv = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const addSpvMutation = useAddSpv();
  const notifications = useNotifications();
  const existingBusinesses = useExistingBusinesses(application);

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: {
      id: '',
      purpose: '',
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

  const addExistingSpv = async (data: CommercialEntitySchemaType) => {
    addSpvMutation.mutate(
      {
        application,
        data: {
          businessId: data.id,
          kindId: data.entityType ?? '',
          partKindId: NodifiEnumKindsPart.SpecialPurposeVehicle,
          selectExisting: true,
        },
      },
      {
        onSuccess: (data) => navigate(`../role-tree/${data.id}`),
        onError: () => {
          notifications.addNotification({
            description: 'Something went wrong. Please try again',
            severity: 'error',
          });
        },
      }
    );
  };

  const addSpv = async (data: CommercialEntitySchemaType) => {
    addSpvMutation.mutate(
      {
        application,
        data: {
          ...data,
          selectExisting: false,
          kindId: data.entityType ?? '',
          partKindId: NodifiEnumKindsPart.SpecialPurposeVehicle,
        },
      },
      {
        onSuccess: (data) => navigate(`../role-tree/${data.id}`),
        onError: () => {
          notifications.addNotification({
            description: 'Something went wrong. Please try again',
            severity: 'error',
          });
        },
      }
    );
  };

  const handleAdd = () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingSpv(data);
        } else {
          addSpv(data);
        }
      },
      // TODO: Remove errors after integration.
      (errors) => console.log('Add Business Errors:', errors)
    )();
  };

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <Link to={`../`}>
          <NavigationBack label="Discovery" />
        </Link>

        <PageTitle title={'Add Special Purpose Vehicle'} />
      </PageHeader>

      <PageContent paddingX={2}>
        <FormProvider {...methods}>
          <AddBusinessBlock existingBusinessOptions={existingBusinesses.data} isSpv />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: addSpvMutation.isLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(`../`),
        }}
      />
    </PageContainer>
  );
};
