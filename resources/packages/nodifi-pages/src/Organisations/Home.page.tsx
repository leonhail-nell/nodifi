import CampaignOutlinedIcon from '@mui/icons-material/CampaignOutlined';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import RecentActorsOutlined from '@mui/icons-material/RecentActorsOutlined';
import { Stack, Typography } from '@mui/material';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import {
  AddKeyContactDrawer,
  ApplicationsTable,
  DateFormat,
  DeleteDialog,
  ExpandableContent,
  IconTile,
  InsightsSection,
  KeyContactsTable,
  KeyValue,
  LayoutGrid,
  LoansTable,
  Modal,
  NewCrmInsightItem,
  PageAlert,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  RelatedApplicationsTable,
  useDeleteOrganisationKeyContact,
  useGetDuplicateOrganisations,
  useGetOrganisation,
  useGetOrganisationHome,
  useMakePrimaryKeyContact,
  useModal,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';

const Home = () => {
  const { organisation } = useValidatedParams('organisation');
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { data: organisationData, isSuccess } = useGetOrganisationHome(organisation, { throwOnError: true });
  const { data: organisationDetails } = useGetOrganisation(organisation);
  const { data: duplicatesData } = useGetDuplicateOrganisations(
    {
      abn: organisationDetails?.abn,
      ...(organisationDetails?.acn && { acn: organisationDetails.acn }),
      ...(organisationDetails?.legalEntityName && { legalName: organisationDetails.legalEntityName }),
      ...(organisationDetails?.businessName && { businessName: organisationDetails.businessName }),
    },
    {
      enabled: !!organisationDetails,
    }
  );

  const { mutate: deleteKeyContact, isPending: isDeleteKeyContactPending } = useDeleteOrganisationKeyContact();
  const { mutate: makePrimaryKeyContact, isPending: isMakePrimaryKeyContactPending } = useMakePrimaryKeyContact();
  const [openAddKeyContact] = useModal(Modal.AddKeyContactDrawer);
  const [openDeleteDialog, closeDeleteDialog, isOpenDeleteDialog] = useModal(Modal.DeleteDialog);
  const [selectedContact, setSelectedContact] = useState('');

  const getInsightsData: NewCrmInsightItem[] = useMemo(
    () =>
      organisationData
        ? [
            { label: 'Number of Enquiries', value: organisationData.numberOfEnquiries },
            { label: 'Total Lending', value: organisationData.totalLending.currency },
            { label: 'Total Commission', value: organisationData.totalCommission.currency },
            { label: 'Active Loans', value: organisationData.activeLoans },
          ]
        : [],
    [organisationData]
  );

  const handleRemoveContact = useCallback(() => {
    if (!organisation || !selectedContact) return;

    deleteKeyContact(
      { organisation, data: { individualId: selectedContact } },
      {
        onSuccess: () => {
          closeDeleteDialog();
          addNotification({
            title: 'Contact Deleted Successfully',
            severity: 'success',
          });
        },
        onError: () => {
          closeDeleteDialog();
          addNotification({
            title: 'Failed to delete a contact',
            severity: 'error',
          });
        },
      }
    );
  }, [organisation, selectedContact, addNotification, deleteKeyContact, closeDeleteDialog]);

  const handleSetPrimaryKeyContact = useCallback(
    (contactId: string) => {
      if (!organisation) return;

      makePrimaryKeyContact(
        { organisation, data: { individualId: contactId } },
        {
          onSuccess: () => {
            addNotification({
              title: 'Primary Contact Set Successfully',
              severity: 'success',
            });
          },
          onError: () => {
            addNotification({
              title: 'Failed to set primary contact',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, makePrimaryKeyContact, organisation]
  );

  if (!isSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Home'} />
      </PageHeader>
      <PageContent spacing={2}>
        <Stack spacing={1}>
          {organisationDetails?.isArchived && (
            <PageAlert
              severity="warning"
              variant="standard"
              label={'This organisation is currently archived, to un-archive edit their details.'}
            />
          )}
          {!!duplicatesData && duplicatesData.length > 1 && (
            <PageAlert
              severity="info"
              variant="standard"
              icon={<RecentActorsOutlined />}
              label={'Potential duplicate organisations found, please review to remove duplicates.'}
              primaryAction={{
                text: 'View',
                onClick: () => navigate(paths.organisations.organisation.duplicates.href(organisation)),
              }}
            />
          )}
        </Stack>
        <Stack spacing={3}>
          <InsightsSection insights={getInsightsData} />
          <Typography variant={'h4'}>Business Details</Typography>
          <LayoutGrid breakPoints={{ xs: 12, sm: 4 }}>
            <Stack spacing={1} direction={'row'} alignItems={'center'}>
              <IconTile
                icon={LocationOnOutlined}
                bgColour={'grey.200'}
                iconColour={'primary'}
                width={'32px'}
                height={'32px'}
                iconSize="small"
              />
              <KeyValue keyText={'Address'} valueText={organisationData?.address} />
            </Stack>
            <Stack spacing={1} direction={'row'} alignItems={'center'}>
              <IconTile
                icon={LocalPhoneOutlined}
                bgColour={'grey.200'}
                iconColour={'primary'}
                width={'32px'}
                height={'32px'}
                iconSize="small"
              />
              <KeyValue keyText={'Phone'} valueText={organisationData?.phone} />
            </Stack>
            <Stack spacing={1} direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
              <Stack spacing={1} direction={'row'} alignItems={'center'}>
                <IconTile
                  icon={CampaignOutlinedIcon}
                  bgColour={'grey.200'}
                  iconColour={'primary'}
                  width={'32px'}
                  height={'32px'}
                  iconSize="small"
                />
                <KeyValue keyText={'Original Lead Source'} valueText={'-'} />
              </Stack>
            </Stack>
          </LayoutGrid>
          <Stack>
            <Typography variant={'body2'} color={'textSecondary'}>
              Other Business Information
            </Typography>
            <LayoutGrid container breakPoints={{ xs: 12, sm: 3, md: 2 }}>
              <KeyValue
                keyText={'ABN Registered Date'}
                valueText={
                  organisationData?.abnRegistrationDate
                    ? format(organisationData?.abnRegistrationDate, DateFormat.DAY_MONTH_YEAR)
                    : '-'
                }
              />
              <KeyValue
                keyText={'GST Registered Date'}
                valueText={
                  organisationData?.gstRegistrationDate
                    ? format(organisationData?.gstRegistrationDate, DateFormat.DAY_MONTH_YEAR)
                    : '-'
                }
              />
            </LayoutGrid>
          </Stack>
          <ExpandableContent label="Business Background" content={organisationData?.businessBackground} />
          {organisationData && (
            <KeyContactsTable
              contacts={organisationData.keyContacts}
              isLoading={isMakePrimaryKeyContactPending}
              onAddContact={openAddKeyContact}
              onViewContact={(id) => navigate(`/individuals/${id}`)}
              onRemoveContact={(contact) => {
                setSelectedContact(contact);
                openDeleteDialog();
              }}
              onSetPrimaryContact={handleSetPrimaryKeyContact}
            />
          )}
          <ApplicationsTable
            applications={organisationData?.applications}
            totalCount={organisationData?.applicationsCount}
            onClickViewAll={() => navigate(paths.organisations.organisation.applications.href(organisation))}
          />
          <LoansTable loans={organisationData?.loans} />
          <RelatedApplicationsTable
            applications={organisationData?.relatedApplications}
            totalCount={organisationData?.relatedApplicationsCount}
            onClickViewAll={() => navigate(paths.organisations.organisation.relatedApplications.href(organisation))}
          />
          <DeleteDialog
            onDelete={handleRemoveContact}
            onClose={closeDeleteDialog}
            onCancel={closeDeleteDialog}
            isLoading={isDeleteKeyContactPending}
            open={isOpenDeleteDialog}
            title={'Delete Contact?'}
            description={`Are you sure you want to delete the contact`}
          />
          <AddKeyContactDrawer />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default Home;
