import { zodResolver } from '@hookform/resolvers/zod';
import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
import ShuffleOutlined from '@mui/icons-material/ShuffleOutlined';
import { Box, Button, Stack } from '@mui/material';
import { NodifiEnumKindsPart, NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { IdInformationDefaultValues, Modal } from '../../../constants';
import {
  useApplicants,
  useChangePersonRole,
  useDeleteAddress,
  useModal,
  usePerson,
  usePersonAddresses,
  useRemovePerson,
  useUpdatePerson,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { editPersonDetailsSchema, EditPersonDetailsSchemaType } from '../../../schemas';
import { EquifaxApplyPersonData } from '../../../types';
import { AddressHistory } from '../../Blocks/People/AddressHistory.component';
import { CitizenshipInformation } from '../../Blocks/People/CitizenshipInformation.component';
import { CopyApplicantAddressHistoryDrawer } from '../../Blocks/People/CopyApplicantAddressHistoryDrawer.component';
import { CopyExistingAddressDrawer } from '../../Blocks/People/CopyExistingAddressDrawer.component';
import { CreditInformation } from '../../Blocks/People/CreditInformation.component';
import { Dependants } from '../../Blocks/People/Dependants.component';
import { EditAddressDrawer } from '../../Blocks/People/EditAddressDrawer.component';
import { IdInformation } from '../../Blocks/People/IdInformation.component';
import { PeopleDetails } from '../../Blocks/People/PeopleDetails.component';
import { PageLoader } from '../../common/Page/PageLoader';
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
  const [editAddressId, setEditAddressId] = useState<string>();
  const { application: applicationId, person: personId } = useParams();
  const {
    data: person,
    isLoading: personIsLoading,
    isSuccess: personIsSuccess,
  } = usePerson(applicationId, personId, { useErrorBoundary: true });
  const { data: personOccupancyHistory } = usePersonAddresses(applicationId, personId);
  const { mutate: updatePerson } = useUpdatePerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved people details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save people details' }),
  });
  const { mutate: changePersonRole } = useChangePersonRole();
  const { mutate: deleteAddress } = useDeleteAddress();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const applicants = useApplicants(applicationId);
  const { mutate: removePerson } = useRemovePerson();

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
    ...(personIsSuccess ? { values: person } : {}),
    mode: 'onBlur',
    resolver: zodResolver(editPersonDetailsSchema),
  });

  const {
    control,
    handleSubmit,
    trigger,
    formState: { isDirty, isValid },
  } = methods;

  const addresses = useMemo(() => personOccupancyHistory?.addresses, [personOccupancyHistory]);

  const handleOpenEditAddress = (id?: string | null) => {
    setEditAddressId(id ?? undefined);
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
      if (applicationId && personId && addressId) {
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

    if (!applicationId || !personId) {
      return addNotification({
        title: 'Application, person ID or address ID is missing',
        severity: 'error',
      });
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
  }, [addNotification, applicationId, getIdInformation, handleSubmit, isDirty, personId, updatePerson]);

  const handleChangeToApplicant = useCallback(() => {
    if (applicationId && personId) {
      changePersonRole(
        { application: applicationId, person: personId, partKind: NodifiEnumKindsPart.Applicant },
        {
          onSuccess: () => {
            addNotification({ title: 'Successfully changed to applicant', severity: 'success' });
          },
          onError: () => addNotification({ title: 'Failed to change person role', severity: 'error' }),
        }
      );
    }
  }, [addNotification, applicationId, changePersonRole, personId]);

  const handleRemoveFromApplication = useCallback(() => {
    if (applicationId && personId) {
      removePerson(
        { application: applicationId, person: personId },
        {
          onSuccess: () => navigate('../'),
          onError: () => addNotification({ title: 'Failed to remove person from application', severity: 'error' }),
        }
      );
    }
  }, [addNotification, applicationId, navigate, personId, removePerson]);

  const handleChangeToNonBorrowingSpouse = useCallback(() => {
    if (applicationId && personId) {
      changePersonRole(
        { application: applicationId, person: personId, partKind: NodifiEnumKindsPart.NonBorrowingSpouse },
        {
          onSuccess: () => {
            addNotification({ title: 'Successfully changed to non borrowing spouse', severity: 'success' });
          },
          onError: () => addNotification({ title: 'Failed to change person role', severity: 'error' }),
        }
      );
    }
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

  const canChangeToNonBorrowingSpouse = applicants.isSuccess && greaterThanOneApplicant && allPeopleAreApplicants;

  const canRemoveFromApplication =
    applicants.isSuccess && greaterThanOneApplicant && allPeopleAreApplicants ? true : applicantIsNonBorrowingSpouse;

  const hasAvailableReports = useMemo(() => {
    return (person?.availableReports?.length ?? 0) > 0;
  }, [person?.availableReports?.length]);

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
    disabled: !hasAvailableReports,
  });

  const applyReportData = useMemo<EquifaxApplyPersonData>(() => {
    const currentAddress = addresses?.find(
      (address: App.ApplicationForms.People.Data.Responses.OccupancyData) =>
        address.type === NodifiEnumValuesOccupancySituation.Current
    );

    return {
      id: personId,
      firstName: firstName,
      middleName: middleName,
      lastName: lastName,
      fullName: [firstName, middleName, lastName].filter(Boolean).join(' '),
      dateOfBirth: dateOfBirth,
      gender: gender,
      driversLicenceNumber: driversLicenceNumber,
      currentAddress: {
        streetName: currentAddress?.address?.streetName ?? '',
        streetType: currentAddress?.address?.streetType ?? '',
        state: currentAddress?.address?.state ?? '',
        fullAddress: currentAddress?.address?.fullAddress ?? '',
      },
    };
  }, [addresses, dateOfBirth, driversLicenceNumber, firstName, gender, lastName, middleName, personId]);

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

          <Box marginBottom={2}>
            <AddressHistory
              addresses={addresses ?? []}
              onEdit={handleOpenEditAddress}
              onAddAddress={openAddAddress}
              onCopyExistingAddress={openCopyExistingDrawer}
              onCopyApplicantAddressHistory={openCopyApplicantDrawer}
              onDelete={handleDeleteAddress}
            />
          </Box>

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
          personId={personId}
          applicationId={applicationId}
          addressId={editAddressId}
          hasCurrentAddress={hasCurrentAddress}
          onClose={() => setEditAddressId(undefined)}
        />
        <EditAddressDrawer
          personId={personId}
          applicationId={applicationId}
          addAddress
          hasCurrentAddress={hasCurrentAddress}
          prefilledEndDate={earliestOccupancyStartDate}
        />
        <CopyExistingAddressDrawer personId={personId} hasCurrentAddress={hasCurrentAddress} />
        <CopyApplicantAddressHistoryDrawer personId={personId} />
      </FormProvider>
      {hasAvailableReports && (
        <EquifaxPersonReportDrawer
          application={applicationId}
          availableProducts={person?.availableReports ?? []}
          personData={applyReportData}
        />
      )}
    </Stack>
  );
};
