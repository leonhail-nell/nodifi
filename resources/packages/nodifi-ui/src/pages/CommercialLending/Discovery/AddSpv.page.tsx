import { zodResolver } from '@hookform/resolvers/zod';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  AddBusiness as AddBusinessBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../components';
import { useAddSpv, useExistingBusinesses } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '../../../schemas';

type AddSpvProps = {
  backButtonProps?: {
    label: string;
    to?: string;
  };
};

export const AddSpv = ({ backButtonProps }: AddSpvProps) => {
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
          purpose: data.purpose ?? '',
          selectExisting: true,
        },
      },
      {
        onSuccess: (data) => navigate(`../../role-tree/${data.id}`, { relative: 'path' }),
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
        onSuccess: (data) => navigate(`../../role-tree/${data.id}`, { relative: 'path' }),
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
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <Link to={backButtonProps?.to ?? `../`}>
          <NavigationBack label={backButtonProps?.label ?? 'Back'} />
        </Link>

        <PageTitle title={'Add Entity'} />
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
          onClick: () => navigate(backButtonProps?.to ?? `../`),
        }}
      />
    </PageContainer>
  );
};
export default AddSpv;
