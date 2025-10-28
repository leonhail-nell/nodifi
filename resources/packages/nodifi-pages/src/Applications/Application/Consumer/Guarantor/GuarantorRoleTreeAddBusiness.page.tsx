import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusiness as AddBusinessBlock,
  CommercialEntitySchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeAddBusinessFormDefaults,
  commercialEntityFormSchema,
  useAddGuarantor,
  useExistingBusinesses,
  useNotifications,
} from '@nodifi/ui';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate, useParams } from 'react-router-dom';

const GuarantorRoleTreeAddBusiness = () => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { mutate: addGuarantorMutation, isLoading } = useAddGuarantor();
  const notifications = useNotifications();
  const existingBusinesses = useExistingBusinesses(application);

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: RoleTreeAddBusinessFormDefaults,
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
        onSuccess: (data) =>
          navigate(paths.applications.application.individual.guarantor.roleTree.structure.href(application, data.id)),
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
        onSuccess: (data) =>
          navigate(paths.applications.application.individual.guarantor.roleTree.structure.href(application, data.id)),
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <Link to={paths.applications.application.individual.guarantor.create.href(application)}>
          <NavigationBack label={'Add Entity'} />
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
          onClick: () => navigate(paths.applications.application.individual.guarantor.create.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default GuarantorRoleTreeAddBusiness;
