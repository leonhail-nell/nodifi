import { PersonalDetails } from '@/components/Application/Individual/PersonalDetails.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import {
  editPersonDetailsSchema,
  EditPersonDetailsSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeEditPersonFormDefaults,
  useNavigation,
  useNode,
  useNotifications,
  usePerson,
  useUpdatePerson,
} from '@nodifi/ui';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const NodePersonDetails = () => {
  const navigate = useNavigate();
  const { application, structure, node: nodeId } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        paths.applications.application.business.entities.structure.node.details.href(
          application || '',
          structure || '',
          nodeId || ''
        )
      ),
    navigateLabel: 'Entity Overview',
  });
  const { addNotification } = useNotifications();
  const { data: node } = useNode(application, nodeId);
  const { mutate: updatePerson, isPending } = useUpdatePerson();
  const { data: person, isSuccess, isFetching } = usePerson(application, node?.entity.id);

  const methods = useForm<EditPersonDetailsSchemaType>({
    defaultValues: RoleTreeEditPersonFormDefaults,
    ...(isSuccess ? { values: person } : {}),
    mode: 'onBlur',
    resolver: zodResolver(editPersonDetailsSchema),
  });

  const {
    handleSubmit,
    formState: { isDirty },
  } = methods;

  const handleUpdate = () => {
    if (!isDirty) {
      return;
    }

    if (!application || !node?.entity.id || !nodeId || !structure) {
      return addNotification({
        title: 'Application or person ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) => {
        updatePerson(
          {
            application,
            person: node?.entity.id,
            data,
          },
          {
            onSuccess: () => {
              addNotification({ title: 'Person details updated successfully', severity: 'success' });
              navigate(
                paths.applications.application.business.entities.structure.node.details.href(
                  application,
                  structure,
                  nodeId
                )
              );
            },
            onError: () => {
              addNotification({ title: 'Failed to update person details', severity: 'error' });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  if (!application || !nodeId || !structure || !node?.entity?.id) {
    console.error('Missing required parameters: application, node, or structure');

    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
        <PageTitle title={'Edit Person Details'} />
      </PageHeader>

      <PageContent isLoading={!!isFetching}>
        <FormProvider {...methods}>
          <PersonalDetails
            applicationId={application}
            personId={node.entity.id}
            driversLicenceState={person?.idInformation.driversLicence.state || undefined}
            passportCountryOfIssue={person?.idInformation.passport.countryOfIssue || undefined}
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleUpdate,
          buttonProps: {
            loading: isPending,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(
              paths.applications.application.business.entities.structure.node.details.href(
                application,
                structure,
                nodeId
              )
            ),
        }}
      />
    </PageContainer>
  );
};

export default NodePersonDetails;
