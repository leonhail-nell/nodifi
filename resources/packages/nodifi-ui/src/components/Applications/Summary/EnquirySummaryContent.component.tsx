import AddShoppingCartOutlined from '@mui/icons-material/AddShoppingCartOutlined';
import AttachMoneyOutlined from '@mui/icons-material/AttachMoneyOutlined';
import BeachAccessOutlined from '@mui/icons-material/BeachAccessOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { Box, IconButton, Stack, Typography } from '@mui/material';
import { NodifiEnumApplicantType } from '@nodifi/types';
import { CrmSummaryPageUnlinkedApplicantExpansion } from '@nodifi/utils/src/storageKeys';
import { marked } from 'marked';
import { useLocalStorage } from '../../../hooks';
import { IconTile } from '../../common/IconTile.component';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { ContentSection } from '../ContentSection.component';
import { SummaryContactsTable } from './SummaryContactsTable.component';
import { UnlinkedApplicantList } from './UnlinkedApplicantList.component';

export const EnquirySummaryContent = ({
  summary,
  application,
}: {
  summary?: App.Crm.Deals.Data.Responses.EnquirySummaryData;
  application: string;
}) => {
  const [expanded, setExpanded] = useLocalStorage<boolean>(CrmSummaryPageUnlinkedApplicantExpansion(application), true);

  return (
    <Stack spacing={2}>
      <LayoutGrid container breakPoints={{ xs: 6, md: 4 }} columnSpacing={2} rowSpacing={2}>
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
          <KeyValue keyText={'Enquiry Amount'} valueText={summary?.enquiryAmount?.currency} />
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
          <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 6, lg: 6, xl: 4 }} columnSpacing={2} rowSpacing={2}>
            <KeyValue keyText={'Original Lead Source'} valueText={summary?.originalLeadSource} />
            <KeyValue keyText={'Best Time to Contact'} valueText={summary?.bestTimeToContact} />
            <KeyValue keyText={'Number of Attempts'} valueText={summary?.numberOfAttempts} />
          </LayoutGrid>
        </Stack>
        <Stack sx={{ width: '50%' }} spacing={1}>
          <Typography variant={'body2'} color={'textSecondary'}>
            Key Dates
          </Typography>
          <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 6, lg: 6, xl: 4 }} columnSpacing={2} rowSpacing={2}>
            <KeyValue keyText={'Created Date'} valueText={summary?.createdDate} />
            <KeyValue keyText={'Closed Date'} valueText={summary?.closedDate} />
            <KeyValue keyText={'Last Updated Date'} valueText={summary?.lastUpdatedDate} />
          </LayoutGrid>
        </Stack>
      </Stack>
      {summary?.latestNote && (
        <>
          <Typography variant={'h4'}>Latest Note</Typography>
          <Stack direction={'row'} spacing={1} alignItems={'flex-start'}>
            <IconTile
              icon={StickyNote2Outlined}
              bgColour="grey.100"
              iconColour="text.primary"
              width={40}
              height={40}
              minWidth={40}
              padding={0}
            />

            <Stack sx={{ width: '70%' }}>
              <Typography variant={'body2'}>{summary?.latestNote?.heading}</Typography>
              <Box
                dangerouslySetInnerHTML={{ __html: marked.parse(summary?.latestNote?.body ?? '', { async: false }) }}
                sx={{ whiteSpace: 'break-spaces', '& *': { m: 0, p: 0 } }}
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
