import { zodResolver } from '@hookform/resolvers/zod';
import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { t } from '@nodifi/i18n';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { CrmEnumsIntroducerAgreementType } from '@nodifi/types';
import {
  ArchiveIndividualDialog,
  EditIndividualDetailsForm,
  editIndividualSchema,
  EditIndividualSchemaType,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetIndividual,
  useModal,
  useNotifications,
  useUpdateIndividual,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const EditIndividualDetails = () => {
  const { individual } = useValidatedParams('individual');
  const { data, isSuccess } = useGetIndividual(individual);
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const [open] = useModal(Modal.ArchiveIndividualDialog);
  const { mutate: updateIndividual, isPending } = useUpdateIndividual();

  const methods = useForm<EditIndividualSchemaType>({
    mode: 'onBlur',
    defaultValues: {
      isSoleTrader: false,
      introducerAgreementType: CrmEnumsIntroducerAgreementType.None,
      introducerCategory: null,
    },
    resolver: zodResolver(editIndividualSchema),
    ...(isSuccess && {
      values: {
        firstName: data.firstName,
        middleName: data.middleName,
        lastName: data.lastName ?? '',
        preferredName: data.preferredName,
        phone: data.phone,
        email: data.email,
        dateOfBirth: data.dateOfBirth ? new Date(data.dateOfBirth) : null,
        isSoleTrader: data.isSoleTrader,
        residentialAddress: data.residentialAddress,
        postalAddress: data.postalAddress,
        abn: data.abn,
        primaryBusinessLocation: data.primaryBusinessLocation,
        legalEntityName: data.legalEntityName,
        businessName: data.businessName,
        website: data.website,
        abnRegistrationDate: data.abnRegistrationDate ? new Date(data.abnRegistrationDate) : null,
        gstRegistrationDate: data.gstRegistrationDate ? new Date(data.gstRegistrationDate) : null,
        businessBackground: data.businessBackground,
        introducerAgreementType: data.introducerAgreementType ?? CrmEnumsIntroducerAgreementType.None,
        introducerCategory: data.introducerCategory,
        introducerOtherCategory: data.introducerOtherCategory,
        introducerPrimaryEmail: data.introducerPrimaryEmail,
        introducerSecondaryEmail: data.introducerSecondaryEmail,
        introducerBankAccountName: data.introducerBankAccountName,
        introducerBankAccountBsb: data.introducerBankAccountBsb,
        introducerBankAccountNumber: data.introducerBankAccountNumber,
      },
    }),
  });

  const {
    handleSubmit,
    formState: { isDirty },
  } = methods;

  const handleSave = useCallback(() => {
    if (!isDirty) return;
    handleSubmit(
      (data) => {
        updateIndividual(
          {
            individual,
            data: {
              ...data,
              website: data?.website
                ? data.website.startsWith('http')
                  ? data.website
                  : `https://${data.website}`
                : null,
            },
          },
          {
            onSuccess: (data) => {
              addNotification({
                description: `Successfully saved individual details.`,
                severity: 'success',
              });

              navigate(individuals.individuals.individual.href(data.id));
            },
            onError: () =>
              addNotification({
                description: 'Failed to save individual details.',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [isDirty, handleSubmit, individual, updateIndividual, addNotification, navigate]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack title={'Back'} to={'../'} />} title={'Edit Details'} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <EditIndividualDetailsForm />
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: isPending,
            disabled: !isDirty,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(`../`),
        }}
        tertiaryAction={{
          text: t('archiveText', { ns: 'newCrm', context: String(data?.isArchived) }),
          buttonProps: {
            startIcon: <Inventory2Outlined />,
            color: 'warning',
          },
          onClick: open,
        }}
      />
      <ArchiveIndividualDialog individual={data} />
    </PageContainer>
  );
};

export default EditIndividualDetails;
