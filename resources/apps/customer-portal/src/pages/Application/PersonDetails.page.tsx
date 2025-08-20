import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  BaseDialog,
  CustomerPersonalDetails,
  DeleteDialog,
  editPersonDetailsSchema,
  EditPersonDetailsSchemaType,
  IdInformationDefaultValues,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PeopleActions,
  useApplicants,
  useChangePersonRole,
  useModal,
  useNotifications,
  usePerson,
  useRemovePerson,
  useUpdatePerson,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const PersonDetails = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { applicationId, personId } = useParams();

  const { data: person, isSuccess, isFetching } = usePerson(applicationId, personId);
  const { mutate: updatePerson } = useUpdatePerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved person details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save person details' }),
  });
  const { data: applicants, isSuccess: isApplicantsSuccess } = useApplicants(applicationId);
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
    () => applicants?.find((applicant) => applicant.entity.id === personId),
    [applicants, personId]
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

    if (!applicationId || !person?.id) {
      return addNotification({
        title: 'Application or person ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) => {
        updatePerson({
          application: applicationId,
          person: person?.id || '',
          data: {
            ...data,
          },
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  const handleChangeToApplicant = useCallback(() => {
    if (!applicationId || !personId) {
      return;
    }

    changePersonRole(
      { application: applicationId, person: personId, partKind: NodifiEnumKindsPart.Applicant },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully changed to applicant', severity: 'success' });
          closeApplicantDialog();
        },
        onError: () => addNotification({ title: 'Failed to change person role', severity: 'error' }),
      }
    );
  }, [applicationId, personId, changePersonRole, addNotification, closeApplicantDialog]);

  const handleRemoveFromApplication = useCallback(() => {
    if (!applicationId || !personId) {
      return;
    }

    removePerson(
      { application: applicationId, person: personId },
      {
        onSuccess: () => {
          navigate(paths.applications.application.href(applicationId));
          closeRemoveFromApplication();
        },
        onError: () => addNotification({ title: 'Failed to remove person from application', severity: 'error' }),
      }
    );
  }, [applicationId, personId, removePerson, navigate, closeRemoveFromApplication, addNotification]);

  const handleChangeToNonBorrowingSpouse = useCallback(() => {
    if (!applicationId || !personId) {
      return;
    }

    changePersonRole(
      {
        application: applicationId,
        person: personId,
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
  }, [applicationId, personId, changePersonRole, addNotification, closeNonBorrowingSpouseDialog]);

  const selectedApplicant = useMemo(
    () => applicants?.find((applicant) => applicant.entity.id === personId),
    [applicants, personId]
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

  if (!applicationId || !activePersonNode || !personId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} label={'Application'} />

        <PageTitle title={activePersonNode?.entity.name} subtitle={activePersonNode?.kind.name} />
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={!!isFetching} />

        <FormProvider {...methods}>
          <Stack spacing={2}>
            <CustomerPersonalDetails
              applicationId={applicationId}
              personId={personId}
              driversLicenceState={person?.idInformation.driversLicence.state || undefined}
              passportCountryOfIssue={person?.idInformation.passport.countryOfIssue || undefined}
            />

            <PeopleActions
              onClickRemoveFromApplication={openRemoveFromApplication}
              onClickChangeToApplicant={openApplicantDialog}
              onClickChangeToNonBorrowingSpouse={openNonBorrowingSpouseDialog}
              changeToApplicant={canChangeToApplicant}
              changeToNonBorrowingSpouse={canChangeToNonBorrowingSpouse}
              removeFromApplication={canRemoveFromApplication}
            />
          </Stack>
        </FormProvider>
      </PageContent>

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

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleUpdate,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.href(applicationId)),
        }}
      />
    </PageContainer>
  );
};

export default PersonDetails;
