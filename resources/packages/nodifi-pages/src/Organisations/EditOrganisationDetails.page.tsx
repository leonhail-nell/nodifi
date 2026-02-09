import { zodResolver } from '@hookform/resolvers/zod';
import Inventory2OutlinedIcon from '@mui/icons-material/Inventory2Outlined';
import { t } from '@nodifi/i18n';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { CrmEnumsIntroducerAgreementType, NodifiEnumKindsBusiness } from '@nodifi/types';
import {
  ArchiveOrganisationDialog,
  EditOrganisationDetailsForm,
  editOrganisationSchema,
  EditOrganisationSchemaType,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetOrganisation,
  useModal,
  useNotifications,
  useUpdateOrganisation,
  useValidatedParams,
} from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const EditOrganisationDetails = () => {
  const { organisation } = useValidatedParams('organisation');
  const { data: organisationData, isSuccess: isSuccessGetOrganisation } = useGetOrganisation(organisation);
  const { addNotification } = useNotifications();
  const [open] = useModal(Modal.ArchiveOrganisationDialog);
  const { mutate: updateOrganisation } = useUpdateOrganisation();
  const navigate = useNavigate();

  const methods = useForm<EditOrganisationSchemaType>({
    mode: 'onBlur',
    defaultValues: {
      introducerAgreementType: CrmEnumsIntroducerAgreementType.None,
      introducerCategory: null,
    },
    resolver: zodResolver(editOrganisationSchema),
    ...(isSuccessGetOrganisation && {
      values: {
        ...organisationData,
        entityType: organisationData.organisationType,
        legalName: organisationData.legalEntityName,
        phone: organisationData.phoneNumber,
        abnRegistrationDate: organisationData.abnRegistrationDate
          ? new Date(organisationData.abnRegistrationDate)
          : null,
        gstRegistrationDate: organisationData.gstRegistrationDate
          ? new Date(organisationData.gstRegistrationDate)
          : null,
        introducerAgreementType: organisationData.introducerAgreementType ?? CrmEnumsIntroducerAgreementType.None,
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
        updateOrganisation(
          {
            organisation,
            data: {
              ...data,
              trustType: data.entityType === NodifiEnumKindsBusiness.Trust ? data.trustType : undefined,
            },
          },
          {
            onSuccess: (data) => {
              addNotification({
                description: `Successfully saved organisation details.`,
                severity: 'success',
              });
              navigate(organisations.organisations.organisation.home.href(data.id));
            },
            onError: (error) => {
              addNotification({
                description: getServerError(error),
                severity: 'error',
              });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [isDirty, handleSubmit, organisation, updateOrganisation, addNotification, navigate]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack title={'Back'} to={'../'} />} title={'Edit Details'} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <EditOrganisationDetailsForm />
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(`../`),
        }}
        tertiaryAction={{
          text: t('archiveText', { ns: 'newCrm', context: String(organisationData?.isArchived) }),
          onClick: open,
          buttonProps: {
            startIcon: <Inventory2OutlinedIcon />,
            color: 'warning',
          },
        }}
      />
      <ArchiveOrganisationDialog organisation={organisationData} />
    </PageContainer>
  );
};

export default EditOrganisationDetails;
