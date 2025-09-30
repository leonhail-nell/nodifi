import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { addExistingPerson, addNewPerson } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router-dom';
import {
  AddPerson as AddPersonBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../../components';
import { AddPersonFormDefaults } from '../../../../constants';
import { useAddPerson, useApplicationType, useExistingPeople } from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { AddPersonSchemaType, addPersonSchema } from '../../../../schemas';

export const RoleTreeAddPerson = () => {
  const { application, node } = useParams();
  const { isCommercial } = useApplicationType();
  const location: Location<{ partKind: App.Data.KindData } | undefined> = useLocation();
  const navigate = useNavigate();
  const { mutate: addPerson, isPending } = useAddPerson();
  const notifications = useNotifications();
  const existingPeople = useExistingPeople(application);

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: AddPersonFormDefaults,
  });
  const { handleSubmit } = methods;

  const { to, label } = useMemo(
    () => (isCommercial ? { to: '../../', label: 'Discovery' } : { to: '../../../', label: 'Entity Structure' }),
    [isCommercial]
  );

  const handleSuccess = useCallback(() => {
    navigate(to);
  }, [to, navigate]);

  const handleError = useCallback(() => {
    notifications.addNotification({
      description: 'Failed to add person node',
      severity: 'error',
    });
  }, [notifications]);

  const handleAdd = async () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingPerson({
            addPerson,
            data,
            application,
            node,
            partKindId: location.state?.partKind.id,
            onSuccess: () => handleSuccess(),
            onError: () => handleError(),
          });
        } else {
          addNewPerson({
            addPerson,
            data,
            application,
            node,
            partKindId: location.state?.partKind.id,
            onSuccess: () => handleSuccess(),
            onError: () => handleError(),
          });
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const pageTitle =
    location.state?.partKind.id === NodifiEnumKindsPart.Partner ||
    location.state?.partKind.id === NodifiEnumKindsPart.Trustee
      ? `Add ${location.state?.partKind.name} (Individual)`
      : `Add ${location.state?.partKind.name}`;

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={3}>
        <Link to={to}>
          <NavigationBack label={label} />
        </Link>

        <PageTitle title={pageTitle} />
      </PageHeader>

      <PageContent paddingX={3}>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPersonBlock existingPeople={existingPeople.data} />
          </Stack>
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
export default RoleTreeAddPerson;
