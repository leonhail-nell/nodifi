import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  AddBusiness as AddBusinessBlock,
  AddSPVFormDefaults,
  commercialEntityFormSchema,
  CommercialEntitySchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddSpv,
  useApplicationType,
  useExistingBusinesses,
  useFeatureAccess,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { addExistingSpv, addSpv } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const AddBusinessSpv = () => {
  const { application } = useValidatedParams(['application']);
  const { isAccessible } = useFeatureAccess();
  const { isCommercial } = useApplicationType();
  const { addNotification } = useNotifications();
  const { mutate: addSpvMutation, isPending } = useAddSpv();
  const navigate = useNavigate();
  const existingBusinesses = useExistingBusinesses({ application, excludeRootBusinesses: true });

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: AddSPVFormDefaults,
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onChange',
  });
  const { handleSubmit } = methods;

  const { to, label } = useMemo(() => {
    if (isCommercial && isAccessible('commercialSoleTrader')) {
      return {
        to: paths.applications.application.commercial.discovery.spvCreate.href(application),
        label: 'Add Entity',
      };
    }

    if (isCommercial) {
      return {
        to: paths.applications.application.commercial.discovery.href(application),
        label: 'Entity Structure',
      };
    }

    return {
      to: paths.applications.application.business.entityStructure.create.href(application),
      label: 'Add Entity',
    };
  }, [isCommercial, isAccessible, application]);

  const handleAdd = useCallback(() => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          return addExistingSpv({
            addSpvMutation,
            data,
            application,
            onSuccess: (data) => {
              if (isCommercial) {
                navigate(
                  paths.applications.application.commercial.discovery.roleTree.structure.href(application, data.id)
                );
              } else {
                navigate(
                  paths.applications.application.business.entityStructure.roleTree.structure.href(application, data.id)
                );
              }
            },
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
          onSuccess: (data) => {
            if (isCommercial) {
              navigate(
                paths.applications.application.commercial.discovery.roleTree.structure.href(application, data.id)
              );
            } else {
              navigate(
                paths.applications.application.business.entityStructure.roleTree.structure.href(application, data.id)
              );
            }
          },
          onError: () =>
            addNotification({
              description: 'Something went wrong. Please try again',
              severity: 'error',
            }),
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, application, addNotification, navigate, addSpvMutation, isCommercial]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <NavigationBack to={to} label={label} />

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
            loading: isPending,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(to),
        }}
      />
    </PageContainer>
  );
};

export default AddBusinessSpv;
