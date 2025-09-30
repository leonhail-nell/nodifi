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
} from '../../../../../components';
import { useAddGuarantor, useExistingBusinesses } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '../../../../../schemas';

type GuarantorRoleTreeAddBusinessProps = {
  backButtonProps: {
    label: string;
    to: string;
  };
};

export const GuarantorRoleTreeAddBusiness = ({ backButtonProps }: GuarantorRoleTreeAddBusinessProps) => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate: addGuarantorMutation, isLoading } = useAddGuarantor();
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
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const addExistingSpv = async (data: CommercialEntitySchemaType) => {
    addGuarantorMutation(
      {
        application,
        data: {
          businessId: data.id,
          kindId: data.entityType ?? '',
          partKindId: NodifiEnumKindsPart.Guarantor,
          purpose: data.purpose,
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
    addGuarantorMutation(
      {
        application,
        data: {
          ...data,
          selectExisting: false,
          kindId: data.entityType ?? '',
          partKindId: NodifiEnumKindsPart.Guarantor,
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
        <Link to={backButtonProps.to}>
          <NavigationBack label={backButtonProps.label} />
        </Link>

        <PageTitle title={'Add Business Guarantor'} />
      </PageHeader>

      <PageContent paddingX={2}>
        <FormProvider {...methods}>
          <AddBusinessBlock existingBusinessOptions={existingBusinesses.data} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: isLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
