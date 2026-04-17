import { PersonalDetails } from '@/components/Application/Individual/PersonalDetails.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { useCustomerIndividualApplication } from '@/hooks/useCustomerIndividualApplication';
import { zodResolver } from '@hookform/resolvers/zod';
import { Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  BaseDialog,
  DeleteDialog,
  editPersonDetailsSchema,
  EditPersonDetailsSchemaType,
  IdInformationDefaultValues,
  Modal,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PeopleActions,
  UnsavedChangesDialog,
  useApplicants,
  useChangePersonRole,
  useModal,
  useNavigation,
  useNotifications,
  usePerson,
  useRemovePerson,
  useUpdatePerson,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo, useRef } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const PersonDetails = () => {
  const ignoreValidationBlockRef = useRef(false);
  const navigate = useNavigate();
  const { application, person } = useValidatedParams(['application', 'person']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.href(application)),
    navigateLabel: 'Application',
  });

  const { addNotification } = useNotifications();
  const { data: applicationData } = useCustomerIndividualApplication(application);
  const { data: personData, isSuccess, isFetching } = usePerson(application, person);
  const { mutate: updatePerson } = useUpdatePerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved person details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save person details' }),
  });
  const { data: applicants, isSuccess: isApplicantsSuccess } = useApplicants(application);
  const { mutate: changePersonRole } = useChangePersonRole();
  const { mutate: removePerson } = useRemovePerson();
  const [openRemoveFromApplication, closeRemoveFromApplication, isOpenRemoveFromApplication] = useModal(
    Modal.DeleteDialog
  );
  const [openNonBorrowingSpouseDialog, closeNonBorrowingSpouseDialog, isOpenNonBorrowingSpouseDialog] = useModal(
    Modal.ChangeToNonBorrowingSpouseDialog
  );

  const [openApplicantDialog, closeApplicantDialog, isOpenApplicantDialog] = useModal(Modal.ChangeToApplicantDialog);

  const activePersonNode = useMemo(
    () => applicants?.find((applicant) => applicant.entity.id === person),
    [applicants, person]
  );

  const methods = useForm<EditPersonDetailsSchemaType>({
    defaultValues: {
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        dateOfBirth: undefined,
        phone: '',
        otherPhone: '',
        email: '',
        gender: undefined,
        maritalStatus: undefined,
      },
      dependants: {
        numberOfDependants: '',
        ageOfDependants: [],
      },
      citizenshipInformation: {
        primaryCountryOfCitizenship: '',
        secondaryCountryOfCitizenship: '',
        visa: '',
        visaExpiryDate: null,
      },
      idInformation: IdInformationDefaultValues,
      creditInformation: {
        comprehensiveCreditScore: '',
        oneScore: '',
        negativeDataScore: '',
        oneToOneScore: '',
        creditDefaults: undefined,
        bankruptcyClaimed: undefined,
        bankruptcyPart9: undefined,
        bankruptcyDeclaredDate: null,
        bankruptcyDischargedDate: null,
      },
    },
    ...(isSuccess ? { values: personData } : {}),
    mode: 'onBlur',
    resolver: zodResolver(editPersonDetailsSchema),
  });

  const {
    handleSubmit,
    formState: { isValid, isDirty },
  } = methods;

  const handleUpdate = () => {
    if (!isDirty) {
      return;
    }
    handleSubmit(
      (data) => {
        updatePerson({
          application,
          person,
          data: {
            ...data,
          },
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const handleChangeToApplicant = useCallback(() => {
    changePersonRole(
      { application, person, partKind: NodifiEnumKindsPart.Applicant },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully changed to applicant', severity: 'success' });
          closeApplicantDialog();
        },
        onError: () => addNotification({ title: 'Failed to change person role', severity: 'error' }),
      }
    );
  }, [changePersonRole, application, person, addNotification, closeApplicantDialog]);

  const handleRemoveFromApplication = useCallback(() => {
    removePerson(
      { application, person },
      {
        onSuccess: () => {
          ignoreValidationBlockRef.current = true;
          navigate(paths.applications.application.individual.href(application));
          closeRemoveFromApplication();
        },
        onError: () => addNotification({ title: 'Failed to remove person from application', severity: 'error' }),
      }
    );
  }, [application, person, removePerson, navigate, closeRemoveFromApplication, addNotification]);

  const handleChangeToNonBorrowingSpouse = useCallback(() => {
    changePersonRole(
      {
        application,
        person,
        partKind: NodifiEnumKindsPart.NonBorrowingSpouse,
      },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully changed to non borrowing spouse', severity: 'success' });
          closeNonBorrowingSpouseDialog();
        },
        onError: () => addNotification({ title: 'Failed to change person role', severity: 'error' }),
      }
    );
  }, [application, person, changePersonRole, addNotification, closeNonBorrowingSpouseDialog]);

  const selectedApplicant = useMemo(
    () => applicants?.find((applicant) => applicant.entity.id === person),
    [applicants, person]
  );

  const greaterThanOneApplicant = useMemo(
    () => isApplicantsSuccess && applicants?.length > 1,
    [isApplicantsSuccess, applicants?.length]
  );

  const applicantIsNonBorrowingSpouse = useMemo(
    () => selectedApplicant?.kind.id === NodifiEnumKindsPart.NonBorrowingSpouse,
    [selectedApplicant?.kind.id]
  );

  const allPeopleAreApplicants = useMemo(
    () => isApplicantsSuccess && applicants?.every((applicant) => applicant.kind.id === NodifiEnumKindsPart.Applicant),
    [isApplicantsSuccess, applicants]
  );

  const canChangeToApplicant = useMemo(
    () => isApplicantsSuccess && greaterThanOneApplicant && applicantIsNonBorrowingSpouse,
    [isApplicantsSuccess, greaterThanOneApplicant, applicantIsNonBorrowingSpouse]
  );

  const canChangeToNonBorrowingSpouse = useMemo(
    () => isApplicantsSuccess && greaterThanOneApplicant && allPeopleAreApplicants,
    [isApplicantsSuccess, greaterThanOneApplicant, allPeopleAreApplicants]
  );

  const canRemoveFromApplication = useMemo(
    () =>
      isApplicantsSuccess && greaterThanOneApplicant && allPeopleAreApplicants ? true : applicantIsNonBorrowingSpouse,
    [isApplicantsSuccess, greaterThanOneApplicant, allPeopleAreApplicants, applicantIsNonBorrowingSpouse]
  );

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <UnsavedChangesDialog
        shouldBlock={() => !isValid && !ignoreValidationBlockRef.current}
        onNavigate={handleUpdate}
      />

      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={activePersonNode?.entity.name}
          subtitle={activePersonNode?.kind.name}
        />
      </PageHeader>

      <FormProvider {...methods}>
        <PageContent isLoading={!!isFetching} spacing={2}>
          <PersonalDetails
            applicationId={application}
            personId={person}
            driversLicenceState={personData?.idInformation.driversLicence.state || undefined}
            passportCountryOfIssue={personData?.idInformation.passport.countryOfIssue || undefined}
          />

          {applicationData && !applicationData.isSoleTrader && (
            <PeopleActions
              onClickRemoveFromApplication={openRemoveFromApplication}
              onClickChangeToApplicant={openApplicantDialog}
              onClickChangeToNonBorrowingSpouse={openNonBorrowingSpouseDialog}
              changeToApplicant={canChangeToApplicant}
              changeToNonBorrowingSpouse={canChangeToNonBorrowingSpouse}
              removeFromApplication={canRemoveFromApplication}
            />
          )}
        </PageContent>
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.individual.income.person.href(application, person)),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => {
            ignoreValidationBlockRef.current = true;
            navigate(paths.applications.application.individual.href(application));
          },
        }}
      />

      <BaseDialog
        open={isOpenApplicantDialog}
        title={'Change to Applicant?'}
        onClose={closeApplicantDialog}
        primaryAction={{
          text: 'Change Type',
          onClick: handleChangeToApplicant,
          buttonProps: {
            variant: 'text',
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: closeApplicantDialog,
          buttonProps: {
            variant: 'text',
            color: 'inherit',
          },
        }}
      >
        <Typography>Are you sure you want to change {selectedApplicant?.entity.name} to an Applicant?</Typography>
      </BaseDialog>

      <BaseDialog
        open={isOpenNonBorrowingSpouseDialog}
        title={'Change to Non-Borrowing Spouse?'}
        onClose={closeNonBorrowingSpouseDialog}
        primaryAction={{
          text: 'Change Type',
          onClick: handleChangeToNonBorrowingSpouse,
          buttonProps: {
            variant: 'text',
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: closeNonBorrowingSpouseDialog,
          buttonProps: {
            variant: 'text',
            color: 'inherit',
          },
        }}
      >
        <Typography>
          Are you sure you want to change {selectedApplicant?.entity.name} to a Non-Borrowing Spouse?
        </Typography>
      </BaseDialog>

      <DeleteDialog
        title={'Remove from Application'}
        onCancel={closeRemoveFromApplication}
        onClose={closeRemoveFromApplication}
        onDelete={handleRemoveFromApplication}
        primaryActionText={'Remove From Application'}
        open={isOpenRemoveFromApplication}
      >
        <Typography>Are you sure you want to delete {selectedApplicant?.entity.name} from the application?</Typography>
      </DeleteDialog>
    </PageContainer>
  );
};

export default PersonDetails;
