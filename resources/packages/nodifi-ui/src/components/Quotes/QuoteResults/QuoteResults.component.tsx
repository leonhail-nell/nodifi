import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import EditOutlined from '@mui/icons-material/EditOutlined';
import ErrorOutline from '@mui/icons-material/ErrorOutline';
import MenuBookOutlined from '@mui/icons-material/MenuBookOutlined';
import { Alert, AlertTitle, Box, Stack, TextField, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  GroupItem,
  NodifiBrokerBibleEnumsApplicantType,
  NodifiBrokerBibleEnumsLoanType,
} from '@nodifi/types';
import { parseLenders } from '@nodifi/utils';
import { debounce } from 'lodash';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { EventType, useFormContext } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { LenderLogos, Modal } from '../../../constants';
import { useLenderResources, useModal } from '../../../hooks';
import { QuoteFormSchemaType } from '../../../schemas';
import { NavigationBack } from '../../common/Navigation/NavigationBack.component';
import { PageHeader } from '../../common/Page/PageHeader.component';
import { PageTitle } from '../../common/Page/PageTitle.component';
import { ActionButtons, PageTitleActionButtons } from '../../common/Page/PageTitleActionButtons.component';
import { ChattelMortgageQuoteResultsSummary } from './ChattelMortgageQuoteResultsSummary.component';
import { ConsumerLoanQuoteResultsSummary } from './ConsumerLoanQuoteResultsSummary.component';
import { BasicTermsAndFeesDrawer } from './Drawers/BasicTermsAndFeesDrawer.component';
import { EditQuoteSetupDrawer } from './Drawers/EditQuoteSetupDrawer.component';
import { GenerateQuotePdfDrawer, GenerateQuotePdfDrawerProps } from './Drawers/GenerateQuotePdf.component';
import { LenderKnowledgeComparisonDrawer } from './Drawers/LenderKnowledgeComparisonDrawer.component';
import { LenderKnowledgeDrawer } from './Drawers/LenderKnowledgeDrawer.component';
import { QuoteResultsTable, QuoteResultsTableData } from './QuoteResultsTable.component';

interface QuoteResultsProps {
  generateQuotePdfDrawerProps: Pick<GenerateQuotePdfDrawerProps, 'onSave'>;
  quote?: QuoteFormSchemaType;
  results?: App.Data.Quotes.ResultData[];
  isLoading?: boolean;
  isForBusiness?: boolean;
  isWizard?: boolean;
  isApplicationQuote?: boolean;
  error?: string;
  onChange: (quote: QuoteFormSchemaType) => void;
  onClickResult?: (row: QuoteResultsTableData) => void;
  onClickBack?: () => void;
}

export const QuoteResults = ({
  quote,
  generateQuotePdfDrawerProps,
  results = [],
  error,
  onChange,
  onClickResult,
  isLoading = false,
  isApplicationQuote = false,
  onClickBack,
}: QuoteResultsProps) => {
  const { control, handleSubmit, setValue, resetField, reset, getValues, register, watch } =
    useFormContext<QuoteFormSchemaType>();
  const [clickedLender, setClickedLender] = useState<(QuoteResultsTableData & { paymentTerms?: string }) | undefined>();
  const [selectedLenderKnowledge, setSelectedLenderKnowledge] = useState<GroupItem>();
  const [openLenderKnowledge] = useModal(Modal.QuoteResultsLenderKnowledge);
  const [openBasicTerms] = useModal(Modal.QuoteResultsBasicTerms);
  const [openGenerateQuotePdf] = useModal(Modal.QuoteResultsGenerateQuotePdf);
  const [openEditQuoteSetupDrawer, closeEditQuoteSetupDrawer] = useModal(Modal.EditQuoteSetupDrawer);
  const [openLenderKnowledgeComparison] = useModal(Modal.LenderKnowledgeComparisonDrawer);
  const navigate = useNavigate();

  const isCommercial = useMemo(() => quote?.type === EnumsApplicationsProductType.ChattelMortgageSSA, [quote?.type]);

  const { data: lenders } = useLenderResources({
    type: 'knowledge',
    applicantType: isCommercial
      ? NodifiBrokerBibleEnumsApplicantType.Commercial
      : NodifiBrokerBibleEnumsApplicantType.Consumer,
    loanType: NodifiBrokerBibleEnumsLoanType.Secured,
  });

  const parsedLenders = useMemo(
    () =>
      parseLenders({
        lenderLogos: LenderLogos,
        lenders: lenders?.data,
        applicantType: isCommercial
          ? NodifiBrokerBibleEnumsApplicantType.Commercial
          : NodifiBrokerBibleEnumsApplicantType.Consumer,
        loanType: NodifiBrokerBibleEnumsLoanType.Secured,
      }),
    [isCommercial, lenders?.data]
  );

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(onChange, (errors) => console.error('Form errors: ', errors))();
      }, 600),
    [handleSubmit, onChange]
  );

  const handleClickRow = useCallback(
    (row: QuoteResultsTableData) => {
      setClickedLender({
        ...row,
        paymentTerms: getValues('loanRequirements.paymentTerms'),
      });

      if (!isApplicationQuote) {
        openBasicTerms();
      }

      onClickResult?.(row);
    },
    [setClickedLender, isApplicationQuote, onClickResult, getValues, openBasicTerms]
  );

  const handleClickRowIcon = useCallback(
    (row: QuoteResultsTableData) => {
      const filteredLenders = parsedLenders.find((lender) =>
        row.lender.replace(/-/g, '').includes(lender.name.toLowerCase().replace(/ /g, ''))
      );

      if (filteredLenders) {
        setSelectedLenderKnowledge(filteredLenders);
        openLenderKnowledge();
      }
    },
    [parsedLenders, openLenderKnowledge, setSelectedLenderKnowledge]
  );

  const quoteResultActions = useMemo((): ActionButtons[] => {
    return [
      {
        startIcon: DescriptionOutlined,
        label: 'PDF',
        variant: 'light',
        disabled: results.length === 0,
        onClick: openGenerateQuotePdf,
      },
      {
        startIcon: MenuBookOutlined,
        label: 'Knowledge',
        variant: 'light',
        onClick: openLenderKnowledgeComparison,
      },
      {
        startIcon: EditOutlined,
        label: 'Edit',
        variant: 'contained',
        onClick: openEditQuoteSetupDrawer,
      },
    ];
  }, [openGenerateQuotePdf, openLenderKnowledgeComparison, openEditQuoteSetupDrawer, results]);

  const handleSaveQuoteSetup = useCallback(
    (quote: QuoteFormSchemaType) => {
      handleSubmit(
        () => {
          onChange(quote);
          closeEditQuoteSetupDrawer();
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [onChange, handleSubmit, closeEditQuoteSetupDrawer]
  );

  useEffect(() => {
    const subscription = watch((_value, { name, type }) => {
      const shouldSubmit =
        (name === 'quoteCustomisation.originationFee' ||
          name === 'quoteCustomisation.customerRateReduction' ||
          name === 'quoteCustomisation.preferredRate' ||
          name === 'quoteCustomisation.brokerageAmount' ||
          name === 'applicantSituationCommercial.incomeVerificationMethod') &&
        type === ('change' as EventType);

      if (shouldSubmit) {
        debouncedHandleSubmit();
      }

      if (name === 'loanRequirements.requiredLoanAmount' && type === ('change' as EventType)) {
        const requiredLoanAmount = _value.loanRequirements?.requiredLoanAmount ?? {};
        const { method, percentage } = _value.loanRequirements?.balloon ?? {};

        if (method === EnumsFinancialMethod.Percentage && percentage) {
          const amount = Number(requiredLoanAmount) * (Number(percentage) / 100);
          setValue('loanRequirements.balloon.amount', amount.toFixed(2).toString());
        }
      }
    });
    return () => subscription.unsubscribe();
  }, [watch, debouncedHandleSubmit, setValue]);

  return (
    <>
      <BasicTermsAndFeesDrawer lender={clickedLender} />
      <EditQuoteSetupDrawer
        quote={quote}
        control={control}
        getValues={getValues}
        register={register}
        reset={reset}
        resetField={resetField}
        setValue={setValue}
        onSave={handleSaveQuoteSetup}
      />
      <GenerateQuotePdfDrawer
        id={quote?.id}
        name={quote?.templateDetails?.name || ''}
        isSaved={!!quote?.id}
        results={results}
        {...generateQuotePdfDrawerProps}
      />
      <LenderKnowledgeDrawer selectedLenderKnowledge={selectedLenderKnowledge} />
      <LenderKnowledgeComparisonDrawer quoteResults={results} parsedLenders={parsedLenders} />

      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack onClick={() => (onClickBack ? onClickBack() : navigate('../'))} label={'Quotes'} />
          }
          title="Lender Comparison"
          subtitle={quote?.type ? t(quote?.type, { ns: 'applicationProductTypes' }) : ''}
          endAdornment={<PageTitleActionButtons actions={quoteResultActions} />}
        />
      </PageHeader>

      <Stack spacing={2}>
        <Box paddingY={1} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Stack direction="row" alignItems="center">
            <Typography width={200} variant="h4">
              Quote Name
            </Typography>
            <TextField {...register('templateDetails.name')} sx={{ flexGrow: 1 }} />
          </Stack>
        </Box>

        {error && (
          <Alert severity="error" icon={<ErrorOutline />}>
            <AlertTitle>Unable to Retrieve Quote</AlertTitle>
            <Typography>{error}</Typography>
          </Alert>
        )}

        {quote?.type === EnumsApplicationsProductType.ChattelMortgageSSA && (
          <ChattelMortgageQuoteResultsSummary
            quote={quote}
            control={control}
            setValue={setValue}
            isLoading={isLoading}
          />
        )}

        {quote?.type === EnumsApplicationsProductType.ConsumerLoan && (
          <ConsumerLoanQuoteResultsSummary quote={quote} control={control} isLoading={isLoading} />
        )}
      </Stack>

      <Stack sx={{ mt: 1, overflow: 'hidden', width: '100%' }}>
        <QuoteResultsTable
          results={results}
          loading={isLoading}
          parsedLenders={parsedLenders}
          maxHeight={'50vh'}
          onClickRow={handleClickRow}
          onClickRowIcon={handleClickRowIcon}
        />
      </Stack>
    </>
  );
};
