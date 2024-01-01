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
  QuoteResultsProps,
  QuoteResultsQuoteCustomisation,
  QuoteResultsTable,
  QuoteResultsTableData,
  SaveAsQuoteDrawer,
  SaveQuoteDrawer,
} from '@/components';
import { BrokerageMethods, DateFormat, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { QuoteFormSchemaType, quoteFormSchema } from '@/pages';
import { zodResolver } from '@hookform/resolvers/zod';
import { DescriptionOutlined, Edit, InfoOutlined, SaveAsOutlined, SaveOutlined } from '@mui/icons-material';
import { Box, Button, Chip, Container, Stack, Typography, debounce } from '@mui/material';
import { format } from 'date-fns';
import { useEffect, useMemo, useState } from 'react';
import { EventType, FormProvider, useForm } from 'react-hook-form';

export const QuoteResults = ({
  quote,
  saveQuoteDrawerProps,
  saveAsQuoteDrawerProps,
  generateQuotePdfDrawerProps,
  onProceedToApplication,
  results,
  onChange,
  isWizard = false,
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
        vendorType: undefined,
        assetCondition: undefined,
        vehicleKnown: undefined,
        nvic: undefined,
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
        preferredRate: '',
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
      console.log('name', name);
      console.log('type', type);
      console.log('value', _value);
      console.log('isDirty', isDirty);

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

  const handleProceedToApplication = () => {
    if (!onProceedToApplication) return;

    if (!getValues('templateDetails.name')) {
      setValue('templateDetails.name', `Quote - ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`);
    }
    if (!getValues('templateDetails.description')) {
      setValue('templateDetails.description', ' ');
    }

    handleSubmit(onProceedToApplication)();
  };

  const isBusinessQuote = quote?.type === 'business';

  return (
    <FormProvider {...methods}>
      <Container maxWidth={'xl'}>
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
        <Stack display={'flex'} direction={'row'} justifyContent={'space-between'} marginBottom={2} marginTop={2}>
          <Box>
            <Typography variant={'h2'}>Quote Estimate</Typography>
            {!isWizard && (
              <Stack flexDirection={'row'}>
                <Typography variant={'h4'} color="text.secondary">
                  {quote?.templateDetails.name || ' '}
                </Typography>
                {!isSaved && (
                  <Chip label="Unsaved Changes" size="small" variant="outlined" color="info" sx={{ marginLeft: 1 }} />
                )}
              </Stack>
            )}
          </Box>
          <Stack direction={'row'} spacing={1}>
            <Box>
              <Button
                variant={'light'}
                sx={{ marginTop: 1 }}
                startIcon={<DescriptionOutlined />}
                onClick={() => openGenerateQuotePdf()}
              >
                PDF
              </Button>
            </Box>
            {!quote?.template && (
              <Box>
                <Button
                  variant={'light'}
                  sx={{ marginTop: 1 }}
                  onClick={() => openSaveQuote()}
                  startIcon={<SaveOutlined />}
                >
                  Save
                </Button>
              </Box>
            )}
            {isSaved && (
              <Box>
                <Button
                  variant={'light'}
                  sx={{ marginTop: 1 }}
                  onClick={() => openSaveAsQuote()}
                  startIcon={<SaveAsOutlined />}
                >
                  Save As
                </Button>
              </Box>
            )}
            <Box>
              <Button variant={'contained'} sx={{ marginTop: 1 }} onClick={() => handleProceedToApplication()}>
                Create Application
              </Button>
            </Box>
          </Stack>
        </Stack>
        <Stack direction={'row'} marginBottom={4}>
          <Box flex={1} paddingRight={2}>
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
                  vendorType={quote?.assetInformation.vendorType}
                  assetCondition={quote?.assetInformation.assetCondition}
                  assetYear={quote?.assetInformation.yearOfManufacture}
                  nvic={quote?.assetInformation.nvic}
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
            <Stack direction={'row'} alignItems={'center'}>
              <Box marginRight={2}>
                <InfoOutlined />
              </Box>
              <Typography variant={'subtitle2'}>
                Reminder: If referring a deal to LMG Asset Finance Referral Hub as either a Tick n Flick or Hybrid Full
                Application, this quote tool and subsequent results are not to be used, should it entail providing
                financial advice to a customer. If financial advice is given, the deal will need to be processed as a
                co-pilot Full Application (commercial), or lodged directly to a lender (consumer).
              </Typography>
            </Stack>
          </Box>
          <Box flex={1}>
            <Typography variant={'h4'} marginBottom={2}>
              Results
            </Typography>
            <QuoteResultsTable
              maxHeight={650}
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
      </Container>
    </FormProvider>
  );
};
