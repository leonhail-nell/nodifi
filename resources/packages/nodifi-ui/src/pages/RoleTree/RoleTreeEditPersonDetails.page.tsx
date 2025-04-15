import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EditPersonDetails,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  UnsavedChangesDialog,
} from '../../components';
import { IdInformationDefaultValues } from '../../constants';
import { useDeleteAddress, useNode, usePerson, usePersonAddresses, useUpdatePerson } from '../../hooks';
import { useNotifications } from '../../providers';
import { EditPersonDetailsSchemaType, editPersonDetailsSchema } from '../../schemas';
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
  const person = usePerson(application, node.data?.entity.id);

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
        <PageTitle title="Edit Person Details" />
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={!!person.isFetching} />

        <UnsavedChangesDialog shouldBlock={!isValid} onBlocked={trigger} onNavigate={handleUpdate} />

        <FormProvider {...methods}>
          <EditPersonDetails addresses={addresses.data} onDeleteAddress={handleDeleteAddress} />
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
