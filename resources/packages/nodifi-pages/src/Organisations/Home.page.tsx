import CampaignOutlinedIcon from '@mui/icons-material/CampaignOutlined';
import ExpandMore from '@mui/icons-material/ExpandMore';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import { Box, Button, Collapse, Stack, Typography } from '@mui/material';
import {
  AddKeyContactDrawer,
  ApplicationsTable,
  DeleteDialog,
  IconTile,
  InsightsSection,
  KeyContactsTable,
  KeyValue,
  LayoutGrid,
  LoansTable,
  Modal,
  NewCrmInsightItem,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  RelatedApplicationsTable,
  useDeleteOrganisationKeyContact,
  useGetOrganisationHome,
  useMakePrimaryKeyContact,
  useModal,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { marked } from 'marked';
import { useCallback, useMemo, useState } from 'react';

const Home = () => {
  const { organisation } = useValidatedParams('organisation');
  const { addNotification } = useNotifications();
  const { data: organisationData, isFetching } = useGetOrganisationHome(organisation);
  const { mutate: deleteKeyContact, isPending: isDeleteKeyContactPending } = useDeleteOrganisationKeyContact();
  const { mutate: makePrimaryKeyContact, isPending: isMakePrimaryKeyContactPending } = useMakePrimaryKeyContact();
  const [openAddKeyCContact] = useModal(Modal.AddKeyContactDrawer);
  const [openDeleteDialog, closeDeleteDialog, isOpenDeleteDialog] = useModal(Modal.DeleteDialog);
  const [expanded, setExpanded] = useState(false);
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

  const handleSetPrimaryContact = useCallback(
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

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Home'} />
      </PageHeader>
      <PageContent spacing={2}>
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
              <KeyValue keyText={'ABN Registered Date'} valueText={organisationData?.abnRegistrationDate} />
              <KeyValue keyText={'GST Registered Date'} valueText={organisationData?.gstRegistrationDate} />
            </LayoutGrid>
          </Stack>
          {organisationData?.businessBackground && (
            <Stack spacing={1}>
              <Typography variant="body2" color="textSecondary">
                Business Background
              </Typography>
              <Box
                sx={{
                  whiteSpace: 'normal',
                  lineHeight: 1.4,
                }}
              >
                <Collapse in={expanded} collapsedSize={`${5 * 1.4}em`} timeout="auto" sx={{ overflow: 'hidden' }}>
                  <Box
                    dangerouslySetInnerHTML={{ __html: marked.parse(organisationData?.businessBackground) }}
                    sx={{
                      'p, div': { margin: 0 },
                    }}
                  />
                </Collapse>
              </Box>
              <Button
                onClick={() => setExpanded(!expanded)}
                color={'info'}
                sx={{ boxShadow: expanded ? 'none' : '0px -17px 10px 2px white' }}
                endIcon={
                  <ExpandMore sx={{ transform: expanded ? 'rotate(180deg)' : 'rotate(0deg)', transition: '200ms' }} />
                }
                size={'small'}
              >
                {expanded ? 'View Less' : 'View More'}
              </Button>
            </Stack>
          )}
          {organisationData && organisationData?.keyContacts.length > 0 && (
            <KeyContactsTable
              contacts={organisationData.keyContacts}
              isLoading={isMakePrimaryKeyContactPending}
              onAddContact={openAddKeyCContact}
              onViewContact={(id) => window.open(`/individuals/${id}`, '_blank')}
              onRemoveContact={(contact) => {
                setSelectedContact(contact);
                openDeleteDialog();
              }}
              onSetPrimaryContact={handleSetPrimaryContact}
            />
          )}
          {organisationData && organisationData.applications.length > 0 && (
            <ApplicationsTable applications={organisationData.applications} />
          )}
          {organisationData && organisationData.loans.length > 0 && <LoansTable loans={organisationData.loans} />}
          {organisationData && organisationData.relatedApplications.length > 0 && (
            <RelatedApplicationsTable applications={organisationData.relatedApplications} />
          )}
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
