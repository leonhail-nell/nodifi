import { zodResolver } from '@hookform/resolvers/zod';
import { NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EditPersonDetails,
  EquifaxPersonReportDrawer,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../components';
import { IdInformationDefaultValues, Modal } from '../../constants';
import {
  useCurrentUser,
  useDeleteAddress,
  useModal,
  useNode,
  usePerson,
  usePersonAddresses,
  useUpdatePerson,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { EditPersonDetailsSchemaType, editPersonDetailsSchema } from '../../schemas';
import { EquifaxThemeProvider } from '../../themes';
import { ApplicationFormNavigationButtonProps } from '../../types';

type RoleTreeEditPersonDetailsPageProps = {
  nextButtonProps: ApplicationFormNavigationButtonProps;
};

export const RoleTreeEditPersonDetailsPage = ({ nextButtonProps }: RoleTreeEditPersonDetailsPageProps) => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: updatePerson } = useUpdatePerson({
    onSuccess: () => addNotification({ severity: 'success', title: 'Saved person details' }),
    onError: () => addNotification({ severity: 'error', title: 'Failed to save person details' }),
  });
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const addresses = usePersonAddresses(application, node.data?.entity.id);
  const deleteAddress = useDeleteAddress();
  const { data: person, isSuccess, isFetching } = usePerson(application, node.data?.entity.id);
  const { data: currentUser } = useCurrentUser();

  const [open] = useModal(Modal.EquifaxPersonReportDrawer);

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
    control,
    handleSubmit,
    trigger,
    formState: { isValid, isDirty },
  } = methods;

  const handleDeleteAddress = (occupancy?: string) => {
    if (!application || !node.data?.entity.id || !occupancy) {
      return addNotification({
        title: 'Application, person ID or address ID is missing',
        severity: 'error',
      });
    }

    deleteAddress.mutate(
      {
        application,
        person: node.data?.entity.id,
        occupancy: occupancy,
      },
      {
        onError: () => {
          addNotification({
            title: 'Address failed to delete',
            severity: 'error',
          });
        },
      }
    );
  };

  const hasAvailableReports = useMemo(() => {
    return (person?.availableReports?.length ?? 0) > 0 && currentUser?.user?.features?.equifaxForApplications;
  }, [currentUser?.user?.features?.equifaxForApplications, person?.availableReports?.length]);

  const peopleActionsMap = useMemo(
    () => [
      ...(hasAvailableReports
        ? [
            {
              label: 'Equifax Reports',
              onClick: open,
            },
          ]
        : []),
    ],
    [hasAvailableReports, open]
  );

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

  const applyReportData = useMemo(() => {
    const currentAddress = addresses.data?.find(
      (address: App.ApplicationForms.People.Data.Responses.OccupancyData) =>
        address.type === NodifiEnumValuesOccupancySituation.Current
    );

    return {
      id: node.data?.entity.id,
      firstName: firstName,
      middleName: middleName,
      lastName: lastName,
      fullName: [firstName, middleName, lastName].filter(Boolean).join(' '),
      dateOfBirth: dateOfBirth,
      gender: gender,
      driversLicenceNumber: driversLicenceNumber ?? '',
      currentAddress: {
        streetName: currentAddress?.address?.streetName ?? '',
        streetType: currentAddress?.address?.streetType ?? '',
        state: currentAddress?.address?.state ?? '',
        fullAddress: currentAddress?.address?.fullAddress ?? '',
      },
    };
  }, [
    addresses.data,
    dateOfBirth,
    driversLicenceNumber,
    firstName,
    gender,
    lastName,
    middleName,
    node.data?.entity.id,
  ]);

  const handleUpdate = () => {
    if (!isDirty) {
      return;
    }

    if (!application || !node.data?.entity.id) {
      return addNotification({
        title: 'Application or person ID is missing',
        severity: 'error',
      });
    }

    handleSubmit(
      (data) => {
        updatePerson({
          application,
          person: node.data?.entity.id,
          data: {
            ...data,
            idInformation: getIdInformation(data),
          },
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <EquifaxThemeProvider>
          <PageTitle title={'Details'} actions={peopleActionsMap} />
        </EquifaxThemeProvider>
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={!!isFetching} />

        <UnsavedChangesDialog shouldBlock={!isValid} onBlocked={trigger} onNavigate={handleUpdate} />

        <FormProvider {...methods}>
          <EditPersonDetails addresses={addresses.data} onDeleteAddress={handleDeleteAddress} />
        </FormProvider>
      </PageContent>

      {hasAvailableReports && (
        <EquifaxPersonReportDrawer
          application={application}
          availableProducts={person?.availableReports ?? []}
          personData={applyReportData}
        />
      )}

      <PageActions
        primaryAction={{
          text: nextButtonProps.label ?? 'Next',
          onClick: () => navigate(nextButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
