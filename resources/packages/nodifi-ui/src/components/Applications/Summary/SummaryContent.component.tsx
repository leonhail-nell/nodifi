import LastPageOutlined from '@mui/icons-material/LastPageOutlined';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { IconButton, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumApplicantType, NodifiEnumValuesFrequency } from '@nodifi/types';
import { fromIsoDate } from '@nodifi/utils';
import { CrmSummaryPageUnlinkedApplicantExpansion } from '@nodifi/utils/src/storageKeys';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { DateFormat } from '../../../constants';
import { useLocalStorage } from '../../../hooks/useLocalStorage';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LenderLogo } from '../../common/LenderLogo.component';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';
import { PageAlert } from '../../common/Page/PageAlert.component';
import { ContentSection } from '../ContentSection.component';
import { SummaryContactsTable } from './SummaryContactsTable.component';
import { UnlinkedApplicantList } from './UnlinkedApplicantList.component';

interface SummaryContentProps {
  summary?: App.Crm.Deals.Data.Responses.DealSummaryData;
  application: string;
}

export const SummaryContent = ({ summary, application }: SummaryContentProps) => {
  const [expanded, setExpanded] = useLocalStorage<boolean>(CrmSummaryPageUnlinkedApplicantExpansion(application), true);

  const formatDate = useCallback((date: string | null | undefined) => {
    const parsed = fromIsoDate(date ?? null);
    return parsed ? format(parsed, DateFormat.HR_DAY_MONTH_YEAR) : null;
  }, []);

  const termEndLabel = useMemo(() => {
    const baseLabel = t(summary?.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' });

    if (
      summary?.paymentFrequency !== NodifiEnumValuesFrequency.Monthly &&
      summary?.paymentFrequency !== NodifiEnumValuesFrequency.Structured
    ) {
      return `${summary?.paymentTerm} ${baseLabel} (${summary?.paymentTermInMonths} Months)`;
    }

    return `${summary?.paymentTerm} ${baseLabel}`;
  }, [summary?.paymentFrequency, summary?.paymentTerm, summary?.paymentTermInMonths]);

  const columnHelper = createColumnHelper<App.Crm.Deals.Data.Responses.PurchaseRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Deals.Data.Responses.PurchaseRowData, any>[]>(
    () => [
      columnHelper.accessor('description', {
        id: 'description',
        header: 'Description',
        cell: ({ row }) => {
          const metadataEntries = Object.entries(row.original.purchaseMetadata);
          return (
            <Stack>
              <Typography>{row.original.description}</Typography>
              {metadataEntries.length > 0 && (
                <Typography variant={'small'} sx={{ display: 'flex', flexWrap: 'wrap', columnGap: 3 }}>
                  {metadataEntries.map(([key, value]) => (
                    <span key={key}>
                      {key}: {value}
                    </span>
                  ))}
                </Typography>
              )}
            </Stack>
          );
        },
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('purchasePrice.currency', {
        id: 'purchasePrice',
        header: 'Purchase Price',
        size: 200,
        footer: () => summary?.totalPurchasePrice.currency ?? '-',
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('depositTrade.currency', {
        id: 'depositTrade',
        header: 'Deposit/Trade',
        size: 200,
        footer: () => summary?.totalDepositTrade.currency ?? '-',
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('amountRequired.currency', {
        id: 'amountRequired',
        header: 'Amount Required',
        size: 200,
        footer: () => summary?.totalAmountRequired.currency ?? '-',
        meta: {
          textOverflow: true,
        },
      }),
    ],
    [
      columnHelper,
      summary?.totalPurchasePrice.currency,
      summary?.totalDepositTrade.currency,
      summary?.totalAmountRequired.currency,
    ]
  );

  return (
    <Stack spacing={2}>
      {summary?.balloonDueInDays && (
        <PageAlert
          severity="warning"
          variant="standard"
          label={`Balloon amount of ${summary.balloon?.amount.currency} due in ${summary.balloonDueInDays} days`}
        />
      )}
      <LayoutGrid container variant={'container'} breakPoints={{ xs: 6, md: 4 }} columnSpacing={2} rowSpacing={2}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <PlaceOutlined />
          </IconButton>
          <KeyValue keyText={'Settlement Date'} valueText={formatDate(summary?.settlementDate)} />
        </Stack>
        {summary?.actualEarlyPayoutDate ? (
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            <IconButton color={'grey'}>
              <LastPageOutlined />
            </IconButton>
            <KeyValue keyText={'Actual Early Payout Date'} valueText={formatDate(summary?.actualEarlyPayoutDate)} />
          </Stack>
        ) : (
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            <IconButton color={'grey'}>
              <LastPageOutlined />
            </IconButton>
            <KeyValue keyText={'Maturity Date'} valueText={formatDate(summary?.maturityDate)} />
          </Stack>
        )}
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <MonetizationOnOutlined />
          </IconButton>
          <KeyValue keyText={'Total Commission'} valueText={summary?.totalCommission.currency} />
        </Stack>
      </LayoutGrid>

      <Typography variant={'h4'}>Loan Details Summary</Typography>
      <LayoutGrid
        container
        variant={'container'}
        breakPoints={{ xs: 6, sm: 4, md: 4, lg: 3, xl: 2 }}
        columnSpacing={2}
        rowSpacing={2}
      >
        {summary?.lender && (
          <LenderLogo slug={summary.lender.slug} name={summary.lender.name} maxWidth={200} maxHeight={25} />
        )}
        <KeyValue keyText={'Lender Reference'} valueText={summary?.lenderReference} />
        <KeyValue keyText={'Total Amount Financed'} valueText={summary?.totalAmountFinanced.currency} />
        <KeyValue
          keyText={'Regular Repayment (Ex AKF)'}
          valueText={`${summary?.regularRepayment?.currency} ${t(summary?.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencyLabel' }).toLowerCase()}`}
        />
        <KeyValue keyText={'Loan Term'} valueText={termEndLabel} />
        <KeyValue keyText={'Balloon Value'} valueText={summary?.balloon?.amount.currency} />
      </LayoutGrid>

      <Typography variant={'h4'}>Purchases Summary</Typography>
      <NodifiTable data={summary?.purchasesSummary ?? []} columns={columns} showFooter fillHeight={false} />

      <Typography variant={'h4'}>Contacts</Typography>
      {summary?.unlinkedApplicants?.length ? (
        <ContentSection
          heading={`${summary.unlinkedApplicants.length} Unlinked Applicants`}
          expanded={expanded}
          onExpanded={() => setExpanded(!expanded)}
        >
          <Typography color={'textSecondary'}>
            We recommend linking these applicants to a contact record, this allows you to keep your data organised and
            view all associated applications in one place.
          </Typography>
          {summary.unlinkedApplicants.map((applicant) => {
            const isBusiness = applicant.applicantType === NodifiEnumApplicantType.Business;

            return <UnlinkedApplicantList key={applicant.id} applicant={applicant} isBusiness={isBusiness} />;
          })}
        </ContentSection>
      ) : null}
      <SummaryContactsTable
        involvedParties={summary?.involvedParties ?? []}
        relatedContacts={summary?.relatedContacts ?? []}
      />

      <Stack spacing={2}>
        <Typography variant={'h4'}>Key Dates</Typography>
        <LayoutGrid container variant={'container'} breakPoints={{ xs: 6, md: 3 }} columnSpacing={2} rowSpacing={2}>
          <KeyValue keyText={'Created Date'} valueText={formatDate(summary?.createdDate)} />
          <KeyValue keyText={'Submitted Date'} valueText={formatDate(summary?.submittedDate)} />
          <KeyValue keyText={'Approved Date'} valueText={formatDate(summary?.approvalDate)} />
          <KeyValue keyText={'Closed Date'} valueText={formatDate(summary?.closedDate)} />
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
