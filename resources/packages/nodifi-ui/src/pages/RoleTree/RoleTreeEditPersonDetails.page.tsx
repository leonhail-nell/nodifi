import {
  EditPersonDetails,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  UnsavedChangesDialog,
} from '@/components';
import { IdInformationDefaultValues } from '@/constants';
import { useDeleteAddress, useNode, usePerson, usePersonAddresses, useUpdatePerson } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditPersonDetailsSchemaType, editPersonDetailsSchema, idInformationSchema } from '@/schemas';
import { ApplicationFormNavigationButtonProps } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useEffect, useRef, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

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
  const person = usePerson(application, node.data?.entity.id);
  const [idOptions, setIdOptions] = useState({
    driversLicence: false,
    medicare: false,
    passport: false,
    proofOfAge: false,
  });

  const initialiseData = useRef(false);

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
    ...(person.isSuccess ? { values: person.data } : {}),
    mode: 'onBlur',
    resolver: zodResolver(editPersonDetailsSchema),
  });

  const {
    handleSubmit,
    getValues,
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

  const getIdInformation = useCallback((): EditPersonDetailsSchemaType['idInformation'] => {
    const values = idInformationSchema.parse(getValues('idInformation'));

    return {
      driversLicence: idOptions.driversLicence ? values.driversLicence : IdInformationDefaultValues.driversLicence,
      medicare: idOptions.medicare ? values.medicare : IdInformationDefaultValues.medicare,
      passport: idOptions.passport ? values.passport : IdInformationDefaultValues.passport,
      proofOfAge: idOptions.proofOfAge ? values.proofOfAge : IdInformationDefaultValues.proofOfAge,
    };
  }, [getValues, idOptions]);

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
            idInformation: getIdInformation(),
          },
        });
      },
      (errors) => console.error('form errors:', errors)
    )();
  };

  useEffect(() => {
    if (person.data && !initialiseData.current) {
      setIdOptions({
        driversLicence:
          !!person.data.idInformation.driversLicence.licenceNumber ||
          !!person.data.idInformation.driversLicence.expiryDate ||
          !!person.data.idInformation.driversLicence.state ||
          !!person.data.idInformation.driversLicence.cardNumber,
        medicare:
          !!person.data.idInformation.medicare.number ||
          !!person.data.idInformation.medicare.expiryDate ||
          !!person.data.idInformation.medicare.cardType ||
          !!person.data.idInformation.medicare.cardPosition,
        passport:
          !!person.data.idInformation.passport.number ||
          !!person.data.idInformation.passport.countryOfIssue ||
          !!person.data.idInformation.passport.expiryDate ||
          !!person.data.idInformation.passport.issueDate,
        proofOfAge: !!person.data.idInformation.proofOfAge.number || !!person.data.idInformation.proofOfAge.state,
      });

      initialiseData.current = true;
    }
  }, [person]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Edit Person Details" />
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={!!person.isFetching} />

        <UnsavedChangesDialog shouldBlock={!isValid} onBlocked={trigger} onNavigate={handleUpdate} />

        <FormProvider {...methods}>
          <EditPersonDetails
            idOptionsState={idOptions}
            setIdOptionsState={setIdOptions}
            addresses={addresses.data}
            onDeleteAddress={handleDeleteAddress}
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: nextButtonProps.label ?? 'Next',
          onClick: () => navigate(nextButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
