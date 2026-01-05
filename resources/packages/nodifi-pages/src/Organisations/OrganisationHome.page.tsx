import CampaignOutlinedIcon from '@mui/icons-material/CampaignOutlined';
import ExpandMore from '@mui/icons-material/ExpandMore';
import LocalPhoneOutlined from '@mui/icons-material/LocalPhoneOutlined';
import LocationOnOutlined from '@mui/icons-material/LocationOnOutlined';
import { Box, Button, Collapse, Stack, Typography } from '@mui/material';
import {
  ApplicationsTable,
  IconTile,
  InsightsSection,
  KeyContactsTable,
  KeyValue,
  LayoutGrid,
  LoansTable,
  NewCrmHeading,
  NewCrmInsightItem,
  OrganisationTabs,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  RelatedApplicationsTable,
  useGetOrganisationHome,
  useValidatedParams,
} from '@nodifi/ui';
import { marked } from 'marked';
import { useMemo, useState } from 'react';

const OrganisationHome = () => {
  const { organisation } = useValidatedParams('organisation');
  const { data: organisationData, isFetching } = useGetOrganisationHome(organisation);
  const [expanded, setExpanded] = useState(false);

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

  if (!organisationData || isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <OrganisationTabs />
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
              <KeyValue keyText={'Address'} valueText={organisationData.address} />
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
              <KeyValue keyText={'Phone'} valueText={organisationData.phone} />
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
              <KeyValue keyText={'ABN Registered Date'} valueText={organisationData.abnRegistrationDate} />
              <KeyValue keyText={'GST Registered Date'} valueText={organisationData.gstRegistrationDate} />
            </LayoutGrid>
          </Stack>
          {organisationData.businessBackground && (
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
                    dangerouslySetInnerHTML={{ __html: marked.parse(organisationData.businessBackground) }}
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
          {organisationData.keyContacts.length > 0 && <KeyContactsTable contacts={organisationData.keyContacts} />}
          {organisationData.applications.length > 0 && (
            <ApplicationsTable applications={organisationData.applications} />
          )}
          {organisationData.loans.length > 0 && <LoansTable loans={organisationData.loans} />}
          {organisationData.relatedApplications.length > 0 && (
            <RelatedApplicationsTable applications={organisationData.relatedApplications} />
          )}
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default OrganisationHome;
