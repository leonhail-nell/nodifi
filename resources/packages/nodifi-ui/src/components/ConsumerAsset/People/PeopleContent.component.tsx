import { zodResolver } from '@hookform/resolvers/zod';
import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
import ShuffleOutlined from '@mui/icons-material/ShuffleOutlined';
import { Button, Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart, NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { generatePersonData } from '@nodifi/utils';
import { useCallback, useMemo, useRef, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { AddPersonConsumerDrawerContainer } from '../..';
import { IdInformationDefaultValues, Modal } from '../../../constants';
import {
  useApplicants,
  useApplicationType,
  useChangePersonRole,
  useCurrentUser,
  useDeleteAddress,
  useModal,
  usePerson,
  usePersonAddresses,
  useRemovePerson,
  useUpdatePerson,
  useValidatedParams,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { editPersonDetailsSchema, EditPersonDetailsSchemaType } from '../../../schemas';
import { EquifaxApplyPersonData } from '../../../types';
import { ApplicationIndividualLinkDrawerContainer } from '../../Applications/ApplicationIndividualLinkDrawerContainer.component';
import { LinkedContactPreviewDrawer } from '../../Applications/LinkedContactPreviewDrawer.component';
import { AddressHistory } from '../../Blocks/People/AddressHistory.component';
import { CitizenshipInformation } from '../../Blocks/People/CitizenshipInformation.component';
import { CopyApplicantAddressHistoryDrawer } from '../../Blocks/People/CopyApplicantAddressHistoryDrawer.component';
import { CopyExistingAddressDrawer } from '../../Blocks/People/CopyExistingAddressDrawer.component';
import { CreditInformation } from '../../Blocks/People/CreditInformation.component';
import { Dependants } from '../../Blocks/People/Dependants.component';
import { AddressFormMethods, EditAddressDrawer } from '../../Blocks/People/EditAddressDrawer.component';
import { IdInformation } from '../../Blocks/People/IdInformation.component';
import { PeopleDetails } from '../../Blocks/People/PeopleDetails.component';
import { PageLoader } from '../../common/Page/PageLoader';
import { EquifaxEnableIntegrationDrawer } from '../../Equifax/EquifaxEnableIntegrationDrawer.component';
import { EquifaxPersonReportDrawer } from '../../Equifax/EquifaxPersonReportDrawer.component';
import { UnsavedChangesDialog } from '../../FinancialScorecard/UnsavedChangesDialog.component';

interface PeopleActionsProps {
  onClickRemoveFromApplication: () => void;
  onClickChangeToApplicant: () => void;
  onClickChangeToNonBorrowingSpouse: () => void;
  removeFromApplication?: boolean;
  changeToApplicant?: boolean;
  changeToNonBorrowingSpouse?: boolean;
}

const PeopleActions = ({
  onClickRemoveFromApplication,
  onClickChangeToApplicant,
  onClickChangeToNonBorrowingSpouse,
  removeFromApplication,
  changeToApplicant,
  changeToNonBorrowingSpouse,
}: PeopleActionsProps) => {
  const showActions = removeFromApplication || changeToApplicant || changeToNonBorrowingSpouse;

  return (
    showActions && (
      <Stack
        direction={'row'}
        spacing={1}
        alignItems={'self-start'}
        padding={1}
        border={'solid'}
        borderColor={(theme) => theme.palette.grey[300]}
        borderRadius={1}
        sx={{ borderWidth: 1 }}
      >
        {removeFromApplication && (
          <Button startIcon={<RemoveCircleOutline />} color={'error'} onClick={onClickRemoveFromApplication}>
            Remove From Application
          </Button>
        )}
        {changeToApplicant && (
          <Button startIcon={<ShuffleOutlined />} color={'info'} onClick={onClickChangeToApplicant}>
            Change To Applicant
          </Button>
        )}
        {changeToNonBorrowingSpouse && (
          <Button startIcon={<ShuffleOutlined />} color={'info'} onClick={onClickChangeToNonBorrowingSpouse}>
            Change To Non-Borrowing Spouse
          </Button>
        )}
      </Stack>
    )
  );
};

export const PeopleContent = () => {
  const [openEditAddress] = useModal(Modal.PeopleEditAddress);
  const [openAddAddress] = useModal(Modal.PeopleAddAddress);
  const [openCopyApplicantDrawer] = useModal(Modal.PeopleCopyApplicantAddressHistory);
  const [openCopyExistingDrawer] = useModal(Modal.PeopleCopyExistingAddress);
  const [, closeLinkDrawer, isLinkDrawerOpen] = useModal(Modal.ApplicationPersonLinkDrawer);
  const [, closePreviewDrawer, isPreviewDrawerOpen] = useModal(Modal.ApplicationPersonLinkedPreviewDrawer);
  const [, closeAddPersonDrawer, isAddPersonDrawerOpen] = useModal(Modal.AddPersonConsumerDrawer);
  const [editAddressId, setEditAddressId] = useState<string>();
  const { application: applicationId, person: personId } = useValidatedParams(['application', 'person']);
  const { isIndividualForBusiness } = useApplicationType();
  const {
    data: person,
    isLoading: personIsLoading,
    isSuccess: personIsSuccess,
  } = usePerson(applicationId, personId, { throwOnError: true });
  const { data: personOccupancyHistory } = usePersonAddresses(applicationId, personId);
  const { mutate: updatePerson, isPending: updatePersonIsPending } = useUpdatePerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved people details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save people details' }),
  });
  const { mutate: changePersonRole } = useChangePersonRole();
  const { mutate: deleteAddress } = useDeleteAddress();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const applicants = useApplicants(applicationId);
  const { mutate: removePerson } = useRemovePerson();
  const { data: currentUser, isNewCrm } = useCurrentUser();

  const methods = useForm<EditPersonDetailsSchemaType>({
    defaultValues: {
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        dateOfBirth: null,
        phone: '',
        otherPhone: '',
        email: '',
        gender: null,
        maritalStatus: null,
        knownByPreviousName: null,
        otherFirstName: '',
        otherMiddleName: '',
        otherLastName: '',
      },
      dependants: {
        numberOfDependants: '',
        ageOfDependants: [],
      },
      citizenshipInformation: {
        primaryCountryOfCitizenship: null,
        secondaryCountryOfCitizenship: null,
        visa: null,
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
    ...(personIsSuccess
      ? {
          values: {
            ...person,
            personalDetails: {
              ...person.personalDetails,
              knownByPreviousName: person.personalDetails.knownByPreviousName || null,
            },
          },
        }
      : {}),
    mode: 'onBlur',
    resolver: zodResolver(editPersonDetailsSchema),
  });

  const {
    watch,
    control,
    handleSubmit,
    trigger,
    formState: { isDirty, isValid },
  } = methods;

  const addresses = useMemo(() => personOccupancyHistory?.addresses, [personOccupancyHistory]);
  const addressFormRef = useRef<AddressFormMethods | null>(null);

  const handleOpenEditAddress = (id?: string | null) => {
    setEditAddressId(id ?? undefined);
    handleUpdate();
    openEditAddress();
  };

  const getIdInformation = useCallback(
    (data: EditPersonDetailsSchemaType): EditPersonDetailsSchemaType['idInformation'] => {
      return {
        driversLicence: {
          ...(data.idInformation.driversLicence.hasDriversLicenseInformation
            ? data.idInformation.driversLicence
            : IdInformationDefaultValues.driversLicence),
        },
        medicare: {
          ...(data.idInformation.medicare.hasMedicareInformation
            ? data.idInformation.medicare
            : IdInformationDefaultValues.medicare),
        },
        passport: {
          ...(data.idInformation.passport.hasPassportInformation
            ? data.idInformation.passport
            : IdInformationDefaultValues.passport),
        },
        proofOfAge: {
          ...(data.idInformation.proofOfAge.hasProofOfAgeInformation
            ? data.idInformation.proofOfAge
            : IdInformationDefaultValues.proofOfAge),
        },
      };
    },
    []
  );

  const handleDeleteAddress = useCallback(
    (addressId?: string) => {
      if (addressId) {
        deleteAddress(
          { application: applicationId, person: personId, occupancy: addressId },
          {
            onError: () => addNotification({ title: 'Failed to delete address', severity: 'error' }),
          }
        );
      }
    },
    [addNotification, applicationId, deleteAddress, personId]
  );

  const handleUpdate = useCallback(() => {
    if (!isDirty) {
      return;
    }

    handleSubmit(
      (data) => {
        updatePerson({
          application: applicationId,
          person: personId,
          data: {
            ...data,
            idInformation: getIdInformation(data),
          },
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [applicationId, getIdInformation, handleSubmit, isDirty, personId, updatePerson]);

  const handleChangeToApplicant = useCallback(() => {
    changePersonRole(
      { application: applicationId, person: personId, partKind: NodifiEnumKindsPart.Applicant },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully changed to applicant', severity: 'success' });
        },
        onError: () => addNotification({ title: 'Failed to change person role', severity: 'error' }),
      }
    );
  }, [addNotification, applicationId, changePersonRole, personId]);

  const handleRemoveFromApplication = useCallback(() => {
    removePerson(
      { application: applicationId, person: personId },
      {
        onSuccess: () => navigate('../'),
        onError: () => addNotification({ title: 'Failed to remove person from application', severity: 'error' }),
      }
    );
  }, [addNotification, applicationId, navigate, personId, removePerson]);

  const handleChangeToNonBorrowingSpouse = useCallback(() => {
    changePersonRole(
      { application: applicationId, person: personId, partKind: NodifiEnumKindsPart.NonBorrowingSpouse },
      {
        onSuccess: () => {
          addNotification({ title: 'Successfully changed to non borrowing spouse', severity: 'success' });
        },
        onError: () => addNotification({ title: 'Failed to change person role', severity: 'error' }),
      }
    );
  }, [addNotification, applicationId, changePersonRole, personId]);

  const hasCurrentAddress = useMemo(() => {
    return addresses?.some(
      (address: App.ApplicationForms.People.Data.Responses.OccupancyData) =>
        address.type === NodifiEnumValuesOccupancySituation.Current
    );
  }, [addresses]);

  const earliestOccupancyStartDate = useMemo(() => {
    if (!addresses || addresses.length === 0) return;

    return addresses?.reduce((latest, current) => {
      const currentStartDate = new Date(current.startDate ?? '');
      return currentStartDate < latest ? currentStartDate : latest;
    }, new Date());
  }, [addresses]);

  const selectedApplicant = applicants.data?.find((applicant) => applicant.entity.id === personId);
  const greaterThanOneApplicant = applicants.isSuccess && applicants.data?.length > 1;
  const applicantIsNonBorrowingSpouse = selectedApplicant?.kind.id === NodifiEnumKindsPart.NonBorrowingSpouse;
  const allPeopleAreApplicants =
    applicants.isSuccess && applicants.data.every((applicant) => applicant.kind.id === NodifiEnumKindsPart.Applicant);

  const canChangeToApplicant = applicants.isSuccess && greaterThanOneApplicant && applicantIsNonBorrowingSpouse;

  const canChangeToNonBorrowingSpouse =
    applicants.isSuccess && greaterThanOneApplicant && allPeopleAreApplicants && !isIndividualForBusiness;

  const canRemoveFromApplication =
    applicants.isSuccess && greaterThanOneApplicant && allPeopleAreApplicants ? true : applicantIsNonBorrowingSpouse;

  const hasEquifaxAccess = useMemo(
    () => currentUser?.user?.defaultGroup?.canUseEquifax ?? false,
    [currentUser?.user?.defaultGroup?.canUseEquifax]
  );

  const [firstName, middleName, lastName, dateOfBirth, gender, driversLicenceNumber] = useWatch({
    control,
    name: [
      'personalDetails.firstName',
      'personalDetails.middleName',
      'personalDetails.lastName',
      'personalDetails.dateOfBirth',
      'personalDetails.gender',
      'idInformation.driversLicence.licenceNumber',
    ],
    disabled: !hasEquifaxAccess,
  });

  const applyReportData = useMemo<EquifaxApplyPersonData>(
    () =>
      generatePersonData(
        firstName,
        middleName,
        lastName,
        dateOfBirth,
        gender,
        driversLicenceNumber,
        addresses,
        personId
      ),
    [addresses, dateOfBirth, driversLicenceNumber, firstName, middleName, lastName, gender, personId]
  );

  const [watchedFirstName, watchedLastName, watchedPhone, watchedEmail] = watch([
    'personalDetails.firstName',
    'personalDetails.lastName',
    'personalDetails.phone',
    'personalDetails.email',
  ]);

  const defaultSearchValues = useMemo(
    () => ({
      firstName: watchedFirstName ?? '',
      lastName: watchedLastName ?? '',
      phone: watchedPhone ?? '',
      email: watchedEmail ?? '',
    }),
    [watchedEmail, watchedFirstName, watchedLastName, watchedPhone]
  );

  const handleUnlink = useCallback(() => {
    updatePerson(
      {
        application: applicationId!,
        person: personId,
        data: { individualId: null },
      },
      {
        onSuccess: () => {
          addNotification({ title: 'Contact unlinked successfully', severity: 'success' });
          closePreviewDrawer();
        },
        onError: () => addNotification({ title: 'Failed to unlink contact', severity: 'error' }),
      }
    );
  }, [addNotification, applicationId, closePreviewDrawer, personId, updatePerson]);

  if (personIsLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack>
      <UnsavedChangesDialog shouldBlock={!isValid} onBlocked={trigger} onNavigate={handleUpdate} />

      <FormProvider {...methods}>
        <Stack spacing={1}>
          <PeopleDetails />
          <Dependants />
          <CitizenshipInformation />
          <IdInformation />
          <CreditInformation />
          <AddressHistory
            ref={addressFormRef}
            addresses={addresses ?? []}
            onEdit={handleOpenEditAddress}
            onAddAddress={() => {
              handleUpdate();
              openAddAddress();
            }}
            onCopyExistingAddress={() => {
              handleUpdate();
              openCopyExistingDrawer();
            }}
            onCopyApplicantAddressHistory={() => {
              handleUpdate();
              openCopyApplicantDrawer();
            }}
            onDelete={(id) => handleDeleteAddress(id)}
          />
          <PeopleActions
            onClickChangeToApplicant={handleChangeToApplicant}
            onClickRemoveFromApplication={handleRemoveFromApplication}
            onClickChangeToNonBorrowingSpouse={handleChangeToNonBorrowingSpouse}
            changeToApplicant={canChangeToApplicant}
            changeToNonBorrowingSpouse={canChangeToNonBorrowingSpouse}
            removeFromApplication={canRemoveFromApplication}
          />
        </Stack>

        <EditAddressDrawer
          ref={addressFormRef}
          personId={personId}
          applicationId={applicationId}
          addressId={editAddressId}
          hasCurrentAddress={hasCurrentAddress}
          onClose={() => setEditAddressId(undefined)}
        />
        <EditAddressDrawer
          ref={addressFormRef}
          personId={personId}
          applicationId={applicationId}
          addAddress
          hasCurrentAddress={hasCurrentAddress}
          prefilledEndDate={earliestOccupancyStartDate}
        />
        <CopyExistingAddressDrawer personId={personId} hasCurrentAddress={hasCurrentAddress} />
        <CopyApplicantAddressHistoryDrawer personId={personId} />
      </FormProvider>
      {hasEquifaxAccess && (
        <EquifaxPersonReportDrawer
          application={applicationId}
          availableProducts={person?.availableReports ?? []}
          personData={applyReportData}
          onOpen={handleUpdate}
        />
      )}
      <EquifaxEnableIntegrationDrawer />

      {isNewCrm && (
        <>
          <ApplicationIndividualLinkDrawerContainer
            open={!!isNewCrm && isLinkDrawerOpen}
            onClose={closeLinkDrawer}
            application={applicationId!}
            personId={personId ?? ''}
            defaultSearchValues={defaultSearchValues}
            canAccessNewCRM={isNewCrm}
          />
          <LinkedContactPreviewDrawer
            id={person?.linkedIndividual?.id}
            type="individual"
            open={!!isNewCrm && isPreviewDrawerOpen}
            onClose={closePreviewDrawer}
            onUnlink={handleUnlink}
            isUnlinking={updatePersonIsPending}
            name={person?.linkedIndividual?.displayName ?? ''}
            phone={person?.linkedIndividual?.phone ?? ''}
            email={person?.linkedIndividual?.email ?? ''}
            dateOfBirth={person?.linkedIndividual?.dateOfBirth ?? ''}
          />
        </>
      )}

      <AddPersonConsumerDrawerContainer
        open={isAddPersonDrawerOpen}
        onClose={closeAddPersonDrawer}
        application={applicationId}
        onSuccess={(person: App.ApplicationForms.Data.Responses.PersonData) => {
          closeAddPersonDrawer();
          navigate(paths.applications.application.individual.people.person.href(applicationId, person.id));
        }}
        canAccessCrm={isNewCrm}
      />
    </Stack>
  );
};
