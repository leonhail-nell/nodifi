import {
  ApplicantSituationCard,
  ApplicantSituationCardCommercial,
  AssetDetailsCard,
  BasicTermsAndFeesDrawer,
  EditApplicantSituationDrawer,
  EditAssetInformationDrawer,
  EditLoanRequirementsDrawer,
  GenerateQuotePdfDrawer,
  LoanRequirementsCard,
  PageHeader,
  PageTitle,
  PageTitleProps,
  QuoteResultsProps,
  QuoteResultsQuoteCustomisation,
  QuoteResultsTable,
  QuoteResultsTableData,
  SaveAsQuoteDrawer,
  SaveQuoteDrawer,
} from '@/components';
import { BrokerageMethods, DateFormat, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType, quoteFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { ContentCopyOutlined, Edit, InfoOutlined, SaveAsOutlined, SaveOutlined } from '@mui/icons-material';
import { Box, Button, Stack, Typography, debounce } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { EventType, FormProvider, useForm } from 'react-hook-form';

export const QuoteResults = ({
  quote,
  saveQuoteDrawerProps,
  saveAsQuoteDrawerProps,
  generateQuotePdfDrawerProps,
  onProceedToApplication,
  results,
  onChange,
  isSaved = false,
  isLoading = false,
}: QuoteResultsProps) => {
  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: undefined,
      assetInformation: {
        assetType: undefined,
        assetSubtype: undefined,
        electricVehicle: undefined,
        vendorType: undefined,
        assetCondition: undefined,
        vehicleKnown: undefined,
        assetNvic: undefined,
        yearOfManufacture: undefined,
      },
      loanRequirements: {
        purchasePrice: '',
        cashDeposit: '0',
        tradeInValue: '0',
        payoutAmount: '0',
        requiredLoanAmount: '',
        balloonMethod: '$',
        balloon: '0',
        preferredLoanTerm: undefined,
        paymentTerms: undefined,
      },
      applicantSituation: {
        dateOfBirth: undefined,
        employmentType: undefined,
        residentialStatus: undefined,
        hasInvestmentProperty: undefined,
        creditDefaults: undefined,
        bankruptcyClaimed: undefined,
        hasCreditScore: undefined,
        creditScore: '',
      },
      applicantSituationCommercial: {
        incomeVerificationMethod: undefined,
        abnRegisteredDate: undefined,
        gstRegistrationDate: undefined,
        employmentType: undefined,
        isGstRegistered: undefined,
        residentialStatus: undefined,
        hasInvestmentProperty: undefined,
        creditDefaults: undefined,
        bankruptcyClaimed: undefined,
        hasCreditScore: undefined,
        creditScore: '',
      },
      quoteCustomisation: {
        originationFee: '',
        customerRateReduction: '',
        preferredRate: '0',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    values: quote,
    mode: 'onChange',
  });
  const {
    formState: { isDirty },
    watch,
    handleSubmit,
    getValues,
    setValue,
  } = methods;
  const [clickedLender, setClickedLender] = useState<(QuoteResultsTableData & { paymentTerms?: string }) | undefined>();
  const [openEditAssetInformation] = useModal(Modal.QuoteResultsEditAssetInformation);
  const [openEditLoanRequirements] = useModal(Modal.QuoteResultsEditLoanRequirements);
  const [openEditApplicantSituation] = useModal(Modal.QuoteResultsEditApplicantSituation);
  const [openBasicTerms] = useModal(Modal.QuoteResultsBasicTerms);
  const [openSaveQuote] = useModal(Modal.QuoteResultsSaveQuote);
  const [openSaveAsQuote] = useModal(Modal.QuoteResultsSaveAsQuote);
  const [openGenerateQuotePdf] = useModal(Modal.QuoteResultsGenerateQuotePdf);

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(onChange)();
      }, 600),
    [handleSubmit, onChange]
  );

  useEffect(() => {
    const subscription = watch((_value, { name, type }) => {
      const shouldSubmit =
        (name === 'quoteCustomisation.originationFee' ||
          name === 'quoteCustomisation.customerRateReduction' ||
          name === 'quoteCustomisation.preferredRate' ||
          name === 'quoteCustomisation.brokerageAmount') &&
        type === ('change' as EventType);

      if (shouldSubmit) {
        debouncedHandleSubmit();
      }
    });
    return () => subscription.unsubscribe();
  }, [watch, debouncedHandleSubmit, isDirty]);

  const handleProceedToApplication = useCallback(() => {
    if (!onProceedToApplication) return;

    if (!getValues('templateDetails.name')) {
      setValue('templateDetails.name', `Quote - ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`);
    }
    if (!getValues('templateDetails.description')) {
      setValue('templateDetails.description', ' ');
    }

    handleSubmit(onProceedToApplication)();
  }, [getValues, onProceedToApplication, handleSubmit, setValue]);

  const isBusinessQuote = quote?.type === 'business';

  const pageActions = useMemo(() => {
    const actions: PageTitleProps['actions'] = [
      {
        label: 'PDF',
        icon: ContentCopyOutlined,
        variant: 'light',
        onClick: () => openGenerateQuotePdf(),
      },
    ];

    if (!quote?.template) {
      actions.push({
        label: 'Save',
        icon: SaveOutlined,
        variant: 'light',
        onClick: () => openSaveQuote(),
      });
    }

    if (!isSaved) {
      actions.push({
        label: 'Save As',
        icon: SaveAsOutlined,
        onClick: () => openSaveAsQuote(),
        variant: 'light',
      });
    }

    actions.push({
      label: 'Create Application',
      onClick: () => handleProceedToApplication(),
    });

    return actions;
  }, [handleProceedToApplication, isSaved, quote?.template, openGenerateQuotePdf, openSaveQuote, openSaveAsQuote]);

  return (
    <FormProvider {...methods}>
      <EditAssetInformationDrawer onSave={onChange} />
      <EditLoanRequirementsDrawer onSave={onChange} />
      <EditApplicantSituationDrawer onSave={onChange} isForBusiness={isBusinessQuote} />
      <BasicTermsAndFeesDrawer lender={clickedLender} />
      <SaveQuoteDrawer onSave={saveQuoteDrawerProps.onSave} />
      <SaveAsQuoteDrawer onSave={saveAsQuoteDrawerProps.onSave} />
      <GenerateQuotePdfDrawer
        id={quote?.id}
        name={quote?.templateDetails?.name || ''}
        isSaved={!!quote?.id}
        results={results}
        {...generateQuotePdfDrawerProps}
      />

      <PageHeader>
        <PageTitle
          title="Quote Estimate"
          subtitle={quote?.id ? quote?.templateDetails.name || ' ' : ' '}
          actions={pageActions}
        />
      </PageHeader>

      <Stack
        direction={{
          xs: 'column-reverse',
          sm: 'row',
        }}
        marginBottom={4}
        spacing={{
          xs: 4,
          xl: 0,
        }}
      >
        <Box paddingRight={2} minWidth={300}>
          <Typography variant={'h4'} marginBottom={2}>
            Quote Customisation
          </Typography>
          <Box marginBottom={2}>
            <QuoteResultsQuoteCustomisation isLoading={isLoading} />
          </Box>
          <Stack marginRight={3} spacing={3} marginBottom={3}>
            <Box>
              <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
                <Typography variant={'h4'}>Asset Details</Typography>
                <Button startIcon={<Edit />} onClick={() => openEditAssetInformation()}>
                  Edit
                </Button>
              </Stack>
              <AssetDetailsCard
                assetType={quote?.assetInformation.assetType}
                assetSubType={quote?.assetInformation.assetSubtype}
                electricVehicle={quote?.assetInformation.electricVehicle}
                vendorType={quote?.assetInformation.vendorType}
                assetCondition={quote?.assetInformation.assetCondition}
                assetYear={quote?.assetInformation.yearOfManufacture}
                nvic={quote?.assetInformation.assetNvic}
              />
            </Box>
            <Box>
              <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
                <Typography variant={'h4'}>Loan Requirement Details</Typography>
                <Button startIcon={<Edit />} onClick={() => openEditLoanRequirements()}>
                  Edit
                </Button>
              </Stack>
              <LoanRequirementsCard
                purchasePrice={quote?.loanRequirements.purchasePrice}
                requiredLoanAmount={quote?.loanRequirements.requiredLoanAmount}
                preferredLoanTerm={quote?.loanRequirements.preferredLoanTerm}
              />
            </Box>
            <Box>
              <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
                <Typography variant={'h4'}>Applicant Situation</Typography>
                <Button startIcon={<Edit />} onClick={() => openEditApplicantSituation()}>
                  Edit
                </Button>
              </Stack>
              {isBusinessQuote ? (
                <ApplicantSituationCardCommercial
                  verificationMethod={quote?.applicantSituationCommercial.incomeVerificationMethod}
                  gstRegistration={quote?.applicantSituationCommercial.gstRegistrationDate}
                  businessType={quote?.applicantSituationCommercial.employmentType}
                  assetBacked={quote?.applicantSituationCommercial.hasInvestmentProperty ? 'Yes' : 'No'}
                  creditDefaults={quote?.applicantSituationCommercial.creditDefaults}
                  previouslyBankrupt={quote?.applicantSituationCommercial.bankruptcyClaimed}
                  creditScore={quote?.applicantSituationCommercial.creditScore}
                />
              ) : (
                <ApplicantSituationCard
                  dateOfBirth={quote?.applicantSituation.dateOfBirth}
                  residentialStatus={quote?.applicantSituation.residentialStatus}
                  creditHistory={quote?.applicantSituation?.creditDefaults}
                  previouslyBankrupt={quote?.applicantSituation?.bankruptcyClaimed}
                  creditScore={quote?.applicantSituation.creditScore}
                />
              )}
            </Box>
          </Stack>
          <Stack direction="row" alignItems="start" spacing={2}>
            <InfoOutlined />
            <Typography variant={'subtitle2'}>
              Reminder: If referring a deal to LMG Asset Finance Referral Hub as either a Tick n Flick or Hybrid Full
              Application, this quote tool and subsequent results are not to be used, should it entail providing
              financial advice to a customer. If financial advice is given, the deal will need to be processed as a
              co-pilot Full Application (commercial), or lodged directly to a lender (consumer).
            </Typography>
          </Stack>
        </Box>
        <Box>
          <Typography variant={'h4'} marginBottom={2}>
            Results
          </Typography>
          <QuoteResultsTable
            results={results}
            loading={isLoading}
            onClickRow={(row) => {
              setClickedLender({
                ...row,
                paymentTerms: getValues('loanRequirements.paymentTerms'),
              });
              openBasicTerms();
            }}
          />
        </Box>
      </Stack>
    </FormProvider>
  );
};
