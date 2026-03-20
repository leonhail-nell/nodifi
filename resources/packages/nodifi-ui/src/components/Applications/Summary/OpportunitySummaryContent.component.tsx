import { zodResolver } from '@hookform/resolvers/zod';
import CheckCircleOutlineOutlined from '@mui/icons-material/CheckCircleOutlineOutlined';
import CheckOutlined from '@mui/icons-material/CheckOutlined';
import Edit from '@mui/icons-material/Edit';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import StickyNote2Outlined from '@mui/icons-material/StickyNote2Outlined';
import { Box, Button, IconButton, Popover, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  EnumsApplicationsProductType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesFrequency,
} from '@nodifi/types';
import { fromIsoDate } from '@nodifi/utils';
import { CrmSummaryPageUnlinkedApplicantExpansion } from '@nodifi/utils/src/storageKeys';
import { format } from 'date-fns';
import { marked } from 'marked';
import { MouseEvent, useCallback, useMemo, useRef, useState } from 'react';
import { useForm } from 'react-hook-form';
import { DateFormat, Modal } from '../../../constants';
import { useModal, useUpdateOpportunitySummary } from '../../../hooks';
import { useLocalStorage } from '../../../hooks/useLocalStorage';
import { useNotifications } from '../../../providers';
import { editOpportunitySummarySchema, EditOpportunitySummarySchemaType } from '../../../schemas';
import { IconTile } from '../../common/IconTile.component';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LenderLogo } from '../../common/LenderLogo.component';
import { PageAlert } from '../../common/Page/PageAlert.component';
import { DatePickerField } from '../../Forms/DatePickerField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ContentSection } from '../ContentSection.component';
import { EditConditionsDrawer } from './EditConditionsDrawer.component';
import { SummaryContactsTable } from './SummaryContactsTable.component';
import { UnlinkedApplicantList } from './UnlinkedApplicantList.component';

interface OpportunitySummaryContentProps {
  application: string;
  summary: App.Crm.Deals.Data.Responses.OpportunitySummaryData;
}

export const OpportunitySummaryContent = ({ application, summary }: OpportunitySummaryContentProps) => {
  const { addNotification } = useNotifications();
  const [openEditConditionsDrawer, closeEditConditionsDrawer] = useModal(Modal.EditConditionsDrawer);
  const [expanded, setExpanded] = useLocalStorage<boolean>(CrmSummaryPageUnlinkedApplicantExpansion(application), true);
  const { mutate: updateOpportunitySummary, isPending: isSavingOpportunity } = useUpdateOpportunitySummary();
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const showEditApprovalDate = useRef(false);

  const {
    control,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<EditOpportunitySummarySchemaType>({
    resolver: zodResolver(editOpportunitySummarySchema),
    mode: 'onBlur',
    defaultValues: {
      approvalConditions: null,
      settlementConditions: null,
      approvalDate: null,
    },
    values: {
      approvalConditions: summary.approvalConditions,
      settlementConditions: summary.settlementConditions,
      approvalDate: summary.approvalDate ? new Date(summary.approvalDate) : null,
    },
  });

  const handleSaveOpportunitySummary = useCallback(
    (data: EditOpportunitySummarySchemaType) => {
      updateOpportunitySummary(
        { application, data },
        {
          onSuccess: () => {
            addNotification({
              title: 'Opportunity summary updated successfully',
              severity: 'success',
            });
          },
          onError: () => {
            addNotification({
              title: 'Failed to update opportunity summary',
              severity: 'error',
            });
          },
        }
      );
    },
    [application, updateOpportunitySummary, addNotification]
  );

  const handleUpdateConditions = useCallback(() => {
    handleSubmit(handleSaveOpportunitySummary)();
    closeEditConditionsDrawer();
  }, [handleSubmit, handleSaveOpportunitySummary, closeEditConditionsDrawer]);

  const handleUpdateApprovalDate = useCallback(() => {
    handleSubmit(handleSaveOpportunitySummary)();
    showEditApprovalDate.current = false;
    setAnchorEl(null);
  }, [handleSubmit, handleSaveOpportunitySummary, setAnchorEl]);

  const handleShowEditApprovalDatePopover = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
    showEditApprovalDate.current = true;
  }, []);

  const handleResetForm = useCallback(() => {
    reset({
      approvalConditions: summary.approvalConditions,
      settlementConditions: summary.settlementConditions,
      approvalDate: summary.approvalDate ? new Date(summary.approvalDate) : null,
    });
  }, [reset, summary.approvalConditions, summary.settlementConditions, summary.approvalDate]);

  const handleHideEditApprovalDatePopover = useCallback(() => {
    setAnchorEl(null);
    showEditApprovalDate.current = false;
    handleResetForm();
  }, [setAnchorEl, handleResetForm]);

  const formatDate = useCallback((date: string | null) => {
    const parsed = fromIsoDate(date);
    return parsed ? format(parsed, DateFormat.HR_DAY_MONTH_YEAR) : null;
  }, []);

  const regularRepaymentLabel = useMemo(
    () =>
      summary.productType === EnumsApplicationsProductType.LeaseNovatedLease ||
      summary.productType === EnumsApplicationsProductType.RentalOperatingLease
        ? 'Regular Repayment (Ex GST & AKF)'
        : 'Regular Repayment (Ex AKF)',
    [summary.productType]
  );

  const termEndLabel = useMemo(() => {
    const baseLabel = t(summary.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' });

    if (
      summary.paymentFrequency !== NodifiEnumValuesFrequency.Monthly &&
      summary.paymentFrequency !== NodifiEnumValuesFrequency.Structured
    ) {
      return `${summary.paymentTerm} ${baseLabel} (${summary.paymentTermInMonths} Months)`;
    }

    return `${summary.paymentTerm} ${baseLabel}`;
  }, [summary.paymentFrequency, summary.paymentTerm, summary.paymentTermInMonths]);

  const closedLostReason = useMemo(
    () => (summary.closedReason ? `Closed Lost. ${summary.closedReason}` : `Closed Lost`),
    [summary.closedReason]
  );

  return (
    <Stack spacing={2}>
      {summary.status === NodifiEnumValuesApplicationStatus.ClosedLost && (
        <PageAlert severity="error" variant="standard" label={closedLostReason} />
      )}
      <LayoutGrid container variant={'container'} breakPoints={{ xs: 6, md: 4 }} columnSpacing={2} rowSpacing={2}>
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <PlaceOutlined />
          </IconButton>
          <KeyValue keyText={'Estimated Settlement Date'} valueText={formatDate(summary.estimatedSettlementDate)} />
        </Stack>
        {summary.approvalDate ? (
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            <IconButton color={'grey'}>
              <CheckCircleOutlineOutlined />
            </IconButton>
            <KeyValue
              keyText={'First Approval Date'}
              valueText={formatDate(summary.approvalDate)}
              valueEndIcon={<Edit fontSize={'small'} color={'info'} />}
              onClickEndIcon={handleShowEditApprovalDatePopover}
            />
            <Popover
              id={'approval-date'}
              open={showEditApprovalDate.current}
              anchorEl={anchorEl}
              onClose={handleHideEditApprovalDatePopover}
              anchorOrigin={{
                vertical: 'bottom',
                horizontal: 'right',
              }}
              transformOrigin={{
                vertical: 'top',
                horizontal: 'right',
              }}
            >
              <Stack direction={'row'} spacing={1} padding={1.5} alignContent={'center'}>
                <FieldWrapper
                  fieldId={'approvalDate'}
                  error={!!errors.approvalDate}
                  errorMessage={errors.approvalDate?.message}
                  disableHelperText
                  renderField={(error, id) => (
                    <DatePickerField
                      id={id}
                      control={control}
                      name={'approvalDate'}
                      format={DateFormat.DAY_MONTH_YEAR}
                      error={error}
                    />
                  )}
                />
                <IconButton
                  sx={{
                    borderRadius: 1,
                    marginTop: 0.4,
                    height: 40,
                    backgroundColor: (theme) => theme.palette.grey[50],
                  }}
                  onClick={handleUpdateApprovalDate}
                >
                  <CheckOutlined />
                </IconButton>
              </Stack>
            </Popover>
          </Stack>
        ) : (
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            <IconButton color={'grey'}>
              <CheckCircleOutlineOutlined />
            </IconButton>
            <KeyValue keyText={'Submitted Date'} valueText={formatDate(summary.submittedDate)} />
          </Stack>
        )}
        <Stack direction={'row'} spacing={1} alignItems={'center'}>
          <IconButton color={'grey'}>
            <MonetizationOnOutlined />
          </IconButton>
          <KeyValue keyText={'Total Commission'} valueText={summary.totalCommission.currency} />
        </Stack>
      </LayoutGrid>

      <Typography variant={'h4'}>Loan Details Summary</Typography>
      <LayoutGrid
        container
        variant={'container'}
        breakPoints={{ xs: 6, sm: 4, md: 4, lg: 3, xl: 2 }}
        rowSpacing={2}
        columnSpacing={2}
      >
        {summary.lender && (
          <LenderLogo slug={summary.lender?.slug} name={summary.lender?.name} maxWidth={200} maxHeight={25} />
        )}
        <KeyValue keyText={'Required Amount'} valueText={summary.requiredAmount.currency} />
        <KeyValue keyText={'Total Amount Financed'} valueText={summary.totalAmountFinanced.currency} />
        <KeyValue
          keyText={regularRepaymentLabel}
          valueText={`${summary.regularRepayment?.currency} ${t(summary.paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencyLabel' }).toLowerCase()}`}
        />
        <KeyValue keyText={'Loan Term'} valueText={termEndLabel} />
        <KeyValue keyText={'Balloon Value'} valueText={summary.balloon?.amount.currency} />
      </LayoutGrid>

      {summary.latestNote && (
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
              <Typography variant={'body2'}>{summary.latestNote.heading}</Typography>
              <Box
                dangerouslySetInnerHTML={{ __html: marked.parse(summary.latestNote.htmlBody ?? '', { async: false }) }}
                sx={{ whiteSpace: 'break-spaces', '& *': { m: 0, p: 0 } }}
              />
            </Stack>
            <Stack sx={{ width: '30%' }}>
              <Typography>{summary.latestNote.author}</Typography>
              <Typography variant={'small'}>
                {summary.latestNote.createdAt ? format(summary.latestNote.createdAt, DateFormat.DAY_MONTH_YEAR) : null}
              </Typography>
            </Stack>
          </Stack>
        </>
      )}

      <Typography variant={'h4'}>Parties</Typography>
      {summary.unlinkedApplicants.length ? (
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
      <SummaryContactsTable involvedParties={summary.involvedParties} relatedContacts={summary.relatedContacts} />

      <Stack direction={'row'} alignContent={'center'} justifyContent={'space-between'}>
        <Typography variant={'h4'}>Conditions</Typography>
        <Button
          variant={'text'}
          color={'primary'}
          startIcon={<Edit fontSize={'small'} />}
          onClick={openEditConditionsDrawer}
        >
          Edit
        </Button>
      </Stack>

      <Stack>
        <Typography variant={'h6'}>Approval Conditions</Typography>
        {summary.approvalConditions ? (
          <Box
            dangerouslySetInnerHTML={{ __html: marked.parse(summary.approvalConditions ?? '', { async: false }) }}
            sx={{ whiteSpace: 'break-spaces' }}
          />
        ) : (
          <Typography color={'textSecondary'}>No approval conditions added.</Typography>
        )}
      </Stack>

      <Stack>
        <Typography variant={'h6'}>Settlement Conditions</Typography>
        {summary.settlementConditions ? (
          <Box
            dangerouslySetInnerHTML={{ __html: marked.parse(summary.settlementConditions ?? '', { async: false }) }}
            sx={{ whiteSpace: 'break-spaces' }}
          />
        ) : (
          <Typography color={'textSecondary'}>No settlement conditions added.</Typography>
        )}
      </Stack>

      <Stack spacing={2}>
        <Typography variant={'h4'}>Key Dates</Typography>
        <LayoutGrid container variant={'container'} breakPoints={{ xs: 6, md: 4 }} columnSpacing={2} rowSpacing={2}>
          <KeyValue keyText={'Created Date'} valueText={formatDate(summary.createdDate)} />
          <KeyValue keyText={'Submitted Date'} valueText={formatDate(summary.submittedDate)} />
          <KeyValue keyText={'Closed Date'} valueText={formatDate(summary.closedDate)} />
        </LayoutGrid>
      </Stack>

      <EditConditionsDrawer
        control={control}
        onReset={handleResetForm}
        onSave={handleUpdateConditions}
        isSaving={isSavingOpportunity}
      />
    </Stack>
  );
};
