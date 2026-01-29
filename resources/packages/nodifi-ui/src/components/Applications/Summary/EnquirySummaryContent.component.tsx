import AddLinkOutlined from '@mui/icons-material/AddLinkOutlined';
import AddShoppingCartOutlined from '@mui/icons-material/AddShoppingCartOutlined';
import AttachMoneyOutlined from '@mui/icons-material/AttachMoneyOutlined';
import BeachAccessOutlined from '@mui/icons-material/BeachAccessOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PermIdentityOutlined from '@mui/icons-material/PermIdentityOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { Avatar, Box, IconButton, Stack, styled, Typography } from '@mui/material';
import { NodifiEnumApplicantType } from '@nodifi/types';
import { formatAbn, formatPhoneWithPattern } from '@nodifi/utils';
import { marked } from 'marked';
import { useState } from 'react';
import { BusinessTypes } from '../../../constants';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { ContentSection } from '../ContentSection.component';
import { SummaryContactsTable } from './SummaryContactsTable.component';

const StyledAvatar = styled(Avatar)(({ theme }) => ({
  backgroundColor: theme.palette.success.lighter,
  borderRadius: 4,
  height: 40,
  width: 40,
  fontSize: 16,
}));

const UnlinkedApplicantList = ({
  applicant,
  isBusiness,
}: {
  applicant: App.Crm.Deals.Data.Responses.PersonData | App.Crm.Deals.Data.Responses.BusinessData;
  isBusiness: boolean;
}) => {
  const getBusinessDisplayTitle = (business: App.Crm.Deals.Data.Responses.BusinessData) => {
    return business.businessType || business.abn
      ? `${business.businessType ? BusinessTypes[business.businessType] : ''} ${business.abn ? `• ABN ${formatAbn(business.abn)}` : ''}`
      : '';
  };

  const getPersonDisplayTitle = (person: App.Crm.Deals.Data.Responses.PersonData) => {
    return person.phone || person.email ? `${formatPhoneWithPattern(person.phone ?? '')} • ${person.email ?? ''}` : '';
  };

  return (
    <Box
      key={applicant.id}
      sx={{
        border: (theme) => `2px solid ${theme.palette.grey[300]}`,
        borderRadius: 1,
        width: '100%',
        padding: 1,
        marginTop: 1,
      }}
    >
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <StyledAvatar
            sx={(theme) => ({
              backgroundColor: isBusiness ? theme.palette.primary.lighter : theme.palette.success.lighter,
            })}
          >
            {isBusiness ? <BusinessOutlined color={'primary'} /> : <PermIdentityOutlined color={'success'} />}
          </StyledAvatar>
          <Stack>
            <Typography>{applicant.name}</Typography>
            <Typography variant={'small'} color={'textSecondary'}>
              {isBusiness
                ? getBusinessDisplayTitle(applicant as App.Crm.Deals.Data.Responses.BusinessData)
                : getPersonDisplayTitle(applicant as App.Crm.Deals.Data.Responses.PersonData)}
            </Typography>
          </Stack>
        </Stack>
        <StyledAvatar>
          <AddLinkOutlined color={'success'} />
        </StyledAvatar>
      </Stack>
    </Box>
  );
};

export const EnquirySummaryContent = ({ summary }: { summary?: App.Crm.Deals.Data.Responses.EnquirySummaryData }) => {
  const [expanded, setExpanded] = useState(true);

  return (
    <Stack spacing={2}>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <AddShoppingCartOutlined />
          </IconButton>
          <KeyValue keyText={'Lead Purpose'} valueText={summary?.leadPurpose} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <AttachMoneyOutlined />
          </IconButton>
          <KeyValue keyText={'Enquiry Amount'} valueText={summary?.enquiryAmount.currency} />
        </Stack>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <BeachAccessOutlined />
          </IconButton>
          <KeyValue keyText={'Loan Type'} valueText={summary?.loanType} />
        </Stack>
      </LayoutGrid>

      <Stack spacing={1} direction={'row'}>
        <Stack sx={{ width: '50%' }} spacing={1}>
          <Typography variant={'body2'} color={'textSecondary'}>
            Other Lead Information
          </Typography>
          <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <KeyValue keyText={'Original Lead Source'} valueText={summary?.originalLeadSource} />
            <KeyValue keyText={'Best Time to Contact'} valueText={summary?.bestTimeToContact} />
            <KeyValue keyText={'Number of Attempts'} valueText={summary?.numberOfAttempts} />
          </LayoutGrid>
        </Stack>
        <Stack sx={{ width: '50%' }} spacing={1}>
          <Typography variant={'body2'} color={'textSecondary'}>
            Key Dates
          </Typography>
          <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            <KeyValue keyText={'Created Date'} valueText={summary?.createdDate} />
            <KeyValue keyText={'Closed Date'} valueText={summary?.closedDate} />
            <KeyValue keyText={'Last Updated Date'} valueText={summary?.lastUpdatedDate} />
          </LayoutGrid>
        </Stack>
      </Stack>
      {summary?.latestNote && (
        <>
          <Typography variant={'h4'}>Latest Note</Typography>
          <Stack direction={'row'} spacing={2}>
            <IconButton color={'grey'}>
              <StickyNote2Outlined />
            </IconButton>

            <Stack sx={{ width: '70%' }}>
              <Typography variant={'body2'}>{summary?.latestNote?.heading}</Typography>
              <Box
                dangerouslySetInnerHTML={{ __html: marked.parse(summary?.latestNote?.body ?? '', { async: false }) }}
                sx={{ whiteSpace: 'break-spaces' }}
              />
            </Stack>
            <Stack sx={{ width: '30%' }}>
              <Typography>{summary?.latestNote?.author}</Typography>
              <Typography variant={'small'}>{summary?.latestNote?.createdAt}</Typography>
            </Stack>
          </Stack>
        </>
      )}

      <Typography variant={'h4'}>Contacts</Typography>
      {summary?.unlinkedApplicants.length ? (
        <ContentSection
          heading={`${summary?.unlinkedApplicants.length} Unlinked Applicants`}
          expanded={expanded}
          onExpanded={() => setExpanded(!expanded)}
        >
          <Typography color={'textSecondary'}>
            We recommend linking these applicants to a contact record, this allows you to keep your data organised and
            view all associated applications in one place.
          </Typography>
          {summary?.unlinkedApplicants.map((applicant) => {
            const isBusiness = applicant.applicantType === NodifiEnumApplicantType.Business;

            return <UnlinkedApplicantList key={applicant.id} applicant={applicant} isBusiness={isBusiness} />;
          })}
        </ContentSection>
      ) : null}
      <SummaryContactsTable
        involvedParties={summary?.involvedParties ?? []}
        relatedContacts={summary?.relatedContacts ?? []}
      />
    </Stack>
  );
};
