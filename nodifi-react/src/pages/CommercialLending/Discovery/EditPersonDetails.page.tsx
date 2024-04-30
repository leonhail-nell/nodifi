import { EditPersonDetails, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { idInformationSchema } from '@/components/Blocks/People/IdInformation/IdInformation.schema';
import { IdInformationDefaultValues } from '@/constants';
import { useDeleteAddress, useNode, usePersonAddresses, useUpdatePerson } from '@/hooks';
import { usePerson } from '@/hooks/CommercialLending/Discovery/usePerson';
import { useNotifications } from '@/providers';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useEffect, useRef, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { EditPersonDetailsSchemaType, editPersonDetailsSchema } from './editPersonDetails.schema';

export const EditPersonDetailsPage = () => {
  const navigate = useNavigate();
  const notifications = useNotifications();
  const updatePerson = useUpdatePerson();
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
    mode: 'onChange',
    resolver: zodResolver(editPersonDetailsSchema),
  });
  const { handleSubmit, getValues } = methods;

  const handleDeleteAddress = (occupancy?: string) => {
    deleteAddress.mutate(
      {
        application,
        person: node.data?.entity.id,
        occupancy: occupancy,
      },
      {
        onError: () => {
          notifications.addNotification({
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
    handleSubmit(
      (data) => {
        updatePerson.mutate(
          {
            application,
            person: node.data?.entity.id,
            data: {
              ...data,
              idInformation: getIdInformation(),
            },
          },
          {
            onSuccess: () => navigate('../..'),
            onError: () => {
              notifications.addNotification({
                title: 'Person details failed to update',
                severity: 'error',
              });
            },
          }
        );
      },
      (errors) => {
        // TODO: Remove errors after integration
        console.log('Update Person Errors: ', errors);
      }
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
          text: 'Save',
          onClick: handleUpdate,
        }}
      />
    </PageContainer>
  );
};
