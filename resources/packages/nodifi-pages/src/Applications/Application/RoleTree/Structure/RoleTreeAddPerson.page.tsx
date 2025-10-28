import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddPerson as AddPersonBlock,
  AddPersonFormDefaults,
  addPersonSchema,
  AddPersonSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddPerson,
  useApplicationType,
  useExistingPeople,
  useNotifications,
} from '@nodifi/ui';
import { addExistingPerson, addNewPerson } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, Location, useLocation, useNavigate, useParams } from 'react-router-dom';

const RoleTreeAddPerson = () => {
  const { application, node } = useParams();
  const { isCommercial, isIndividualForBusiness } = useApplicationType();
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

  const { to, label } = useMemo(() => {
    if (isIndividualForBusiness) {
      return { to: paths.applications.application.individual.guarantor.href(application), label: 'Entity Structure' };
    }

    if (isCommercial) {
      return { to: paths.applications.application.commercial.discovery.href(application), label: 'Discovery' };
    }

    return { to: paths.applications.application.business.entityStructure.href(application), label: 'Entity Structure' };
  }, [isCommercial, application, isIndividualForBusiness]);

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
    <PageContainer size={'xl'} disableGutters={false}>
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
