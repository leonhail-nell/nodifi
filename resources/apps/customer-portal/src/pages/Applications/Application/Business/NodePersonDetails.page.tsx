import { PersonalDetails } from '@/components/Application/Individual/PersonalDetails.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  editPersonDetailsSchema,
  EditPersonDetailsSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  RoleTreeEditPersonFormDefaults,
  UnsavedChangesDialog,
  useApplicationType,
  useNavigation,
  useNode,
  useNotifications,
  usePerson,
  useUpdatePerson,
  useValidatedParams,
} from '@nodifi/ui';
import { useRef } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const NodePersonDetails = () => {
  const ignoreValidationBlockRef = useRef(false);
  const navigate = useNavigate();
  const { isIndividualForBusiness } = useApplicationType();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
              application,
              structure,
              nodeId
            )
          : paths.applications.application.business.entities.structure.node.details.href(application, structure, nodeId)
      ),
    navigateLabel: isIndividualForBusiness ? 'Guarantor Overview' : 'Entity Overview',
  });
  const { addNotification } = useNotifications();
  const { data: node } = useNode(application, nodeId);
  const { mutate: updatePerson } = useUpdatePerson();
  const { data: person, isSuccess, isFetching } = usePerson(application, node?.entity.id);

  const methods = useForm<EditPersonDetailsSchemaType>({
    defaultValues: RoleTreeEditPersonFormDefaults,
    ...(isSuccess ? { values: person } : {}),
    mode: 'onBlur',
    resolver: zodResolver(editPersonDetailsSchema),
  });

  const {
    handleSubmit,
    formState: { isDirty, isValid },
  } = methods;

  const handleUpdate = () => {
    if (!isDirty) {
      return;
    }

    if (!node?.entity.id) {
      console.error('Missing required parameters: entity id');
      return;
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
            onSuccess: () => addNotification({ title: 'Person details updated successfully', severity: 'success' }),
            onError: () => addNotification({ title: 'Failed to update person details', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <UnsavedChangesDialog
        shouldBlock={() => !isValid && !ignoreValidationBlockRef.current}
        onNavigate={handleUpdate}
      />
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Edit Person Details'}
        />
      </PageHeader>

      <PageContent isLoading={!!isFetching}>
        <FormProvider {...methods}>
          <PersonalDetails
            applicationId={application}
            personId={node?.entity?.id || ''}
            driversLicenceState={person?.idInformation.driversLicence.state || undefined}
            passportCountryOfIssue={person?.idInformation.passport.countryOfIssue || undefined}
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () =>
            navigate(
              isIndividualForBusiness
                ? paths.applications.application.individual.guarantor.roleTree.structure.node.income.person.href(
                    application,
                    structure,
                    nodeId,
                    node?.entity.id || ''
                  )
                : paths.applications.application.business.entities.structure.node.income.person.href(
                    application,
                    structure,
                    nodeId,
                    node?.entity.id || ''
                  )
            ),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => {
            ignoreValidationBlockRef.current = true;
            onBackNavigation?.();
          },
        }}
      />
    </PageContainer>
  );
};

export default NodePersonDetails;
