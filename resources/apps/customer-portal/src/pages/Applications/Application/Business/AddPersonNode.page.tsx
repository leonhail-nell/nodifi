import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddPerson,
  AddPersonFormDefaults,
  addPersonSchema,
  AddPersonSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAddPerson,
  useApplicationType,
  useExistingPeople,
  useNavigation,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { addExistingPerson, addNewPerson } from '@nodifi/utils';
import { useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Location, useLocation, useNavigate } from 'react-router';

const AddPersonNode = () => {
  const navigate = useNavigate();
  const { isIndividualForBusiness } = useApplicationType();
  const { application, structure, node } = useValidatedParams(['application', 'structure', 'node']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.href(application, structure)
          : paths.applications.application.business.entities.structure.href(application, structure)
      ),
    navigateLabel: isIndividualForBusiness ? 'Guarantors' : 'Application',
  });
  const location: Location<{ partKind: App.Data.KindData } | undefined> = useLocation();
  const { mutate: addPerson, isPending } = useAddPerson();
  const { addNotification } = useNotifications();
  const existingPeople = useExistingPeople({ application });

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: AddPersonFormDefaults,
  });
  const { handleSubmit } = methods;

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
            onSuccess: () =>
              navigate(
                isIndividualForBusiness
                  ? paths.applications.application.individual.guarantor.roleTree.structure.href(application, structure)
                  : paths.applications.application.business.entities.structure.href(application, structure)
              ),
            onError: () =>
              addNotification({
                description: 'Failed to add business node',
                severity: 'error',
              }),
          });
        } else {
          addNewPerson({
            addPerson,
            data,
            application,
            node,
            partKindId: location.state?.partKind.id,
            onSuccess: () =>
              navigate(
                isIndividualForBusiness
                  ? paths.applications.application.individual.guarantor.roleTree.structure.href(application, structure)
                  : paths.applications.application.business.entities.structure.href(application, structure)
              ),
            onError: () =>
              addNotification({
                description: 'Failed to add business node',
                severity: 'error',
              }),
          });
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const pageTitle = useMemo(
    () =>
      location.state?.partKind.id === NodifiEnumKindsPart.Partner ||
      location.state?.partKind.id === NodifiEnumKindsPart.Trustee
        ? `Add ${location.state?.partKind.name} (Individual)`
        : `Add ${location.state?.partKind.name}`,
    [location.state?.partKind.name, location.state?.partKind.id]
  );

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={pageTitle}
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPerson existingPeople={existingPeople.data} />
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
          onClick: () =>
            navigate(
              isIndividualForBusiness
                ? paths.applications.application.individual.guarantor.roleTree.structure.href(application, structure)
                : paths.applications.application.business.entities.structure.href(application, structure)
            ),
        }}
      />
    </PageContainer>
  );
};

export default AddPersonNode;
