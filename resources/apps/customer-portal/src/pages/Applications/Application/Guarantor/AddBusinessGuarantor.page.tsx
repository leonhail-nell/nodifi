import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusiness as AddBusinessBlock,
  commercialEntityFormSchema,
  CommercialEntitySchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeAddBusinessFormDefaults,
  useAddGuarantor,
  useExistingBusinesses,
  useNavigation,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const AddBusinessGuarantor = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams(['application']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.guarantor.create.href(application)),
    navigateLabel: 'Guarantor Type',
  });

  const { mutate: addGuarantorMutation, isPending } = useAddGuarantor();
  const notifications = useNotifications();
  const existingBusinesses = useExistingBusinesses({ application });

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: RoleTreeAddBusinessFormDefaults,
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const addExistingGuarantor = async (data: CommercialEntitySchemaType) => {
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

  const addGuarantor = async (data: CommercialEntitySchemaType) => {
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
          addExistingGuarantor(data);
        } else {
          addGuarantor(data);
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Add Business Guarantor'}
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <AddBusinessBlock existingBusinessOptions={existingBusinesses.data} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: isPending,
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

export default AddBusinessGuarantor;
