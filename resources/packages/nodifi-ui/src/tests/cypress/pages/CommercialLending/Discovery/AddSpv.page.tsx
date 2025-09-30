import { zodResolver } from '@hookform/resolvers/zod';
import { addExistingSpv, addSpv } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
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
import { AddSPVFormDefaults } from '../../../../../constants';
import { useAddSpv, useApplicationType, useExistingBusinesses } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { commercialEntityFormSchema, CommercialEntitySchemaType } from '../../../../../schemas';

export const AddSpv = () => {
  const { application } = useParams();
  const { isCommercial } = useApplicationType();
  const { addNotification } = useNotifications();
  const { mutate: addSpvMutation, isPending } = useAddSpv();
  const navigate = useNavigate();
  const existingBusinesses = useExistingBusinesses(application);

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: AddSPVFormDefaults,
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onChange',
  });
  const { handleSubmit } = methods;

  const { to, label } = useMemo(
    () => (isCommercial ? { to: '../', label: 'Discovery' } : { to: '../', label: 'Add Entity' }),
    [isCommercial]
  );

  const handleAdd = useCallback(() => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          return addExistingSpv({
            addSpvMutation,
            data,
            application,
            onSuccess: (data) => navigate(`../../role-tree/${data.id}`, { relative: 'path' }),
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
          onSuccess: (data) => navigate(`../../role-tree/${data.id}`, { relative: 'path' }),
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

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <Link to={to}>
          <NavigationBack label={label} />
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
