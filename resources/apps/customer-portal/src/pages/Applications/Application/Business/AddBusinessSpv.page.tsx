import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  AddBusiness,
  AddSPVFormDefaults,
  commercialEntityFormSchema,
  CommercialEntitySchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddSpv,
  useExistingBusinesses,
  useNavigation,
  useNotifications,
} from '@nodifi/ui';
import { addExistingSpv, addSpv } from '@nodifi/utils';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const AddBusinessSpv = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.business.entities.create.href(application || '')),
    navigateLabel: 'Application',
  });
  const { addNotification } = useNotifications();
  const { mutate: addSpvMutation, isPending } = useAddSpv();
  const existingBusinesses = useExistingBusinesses({ application, excludeRootBusinesses: true });

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: AddSPVFormDefaults,
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onBlur',
  });
  const { handleSubmit } = methods;

  const handleAdd = useCallback(() => {
    if (!application) {
      console.error('Application ID is missing in the URL parameters.');
      return;
    }

    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          return addExistingSpv({
            addSpvMutation,
            data,
            application,
            onSuccess: (data) =>
              navigate(paths.applications.application.business.entities.structure.href(application, data.id)),
            onError: () =>
              addNotification({
                description: 'Something went wrong. Please try again',
                severity: 'error',
              }),
          });
        }

        return addSpv({
          addSpvMutation,
          data,
          application,
          onSuccess: (data) =>
            navigate(paths.applications.application.business.entities.structure.href(application, data.id)),
          onError: () =>
            addNotification({
              description: 'Something went wrong. Please try again',
              severity: 'error',
            }),
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, application, addNotification, navigate, addSpvMutation]);

  if (!application) {
    console.error('Application ID is missing in the URL parameters.');
    return;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Add Entity'}
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <AddBusiness existingBusinessOptions={existingBusinesses.data} isSpv />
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
          onClick: () => navigate(paths.applications.application.business.entities.create.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default AddBusinessSpv;
