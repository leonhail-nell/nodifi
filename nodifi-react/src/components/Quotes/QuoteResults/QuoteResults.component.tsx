import {
  ApplicantSituationCard,
  ApplicantSituationCardCommercial,
  AssetDetailsCard,
  EditApplicantSituationDrawer,
  EditAssetDetailsDrawer,
  EditLoanRequirementsDrawer,
  FieldWrapper,
  GenerateQuotePdfDrawer,
  LoanRequirementsCard,
  QuoteResultsProps,
  QuoteResultsTable,
  QuoteResultsTableData,
  SaveAsQuoteDrawer,
  SaveQuoteDrawer,
} from '@/components';
import { DateFormat, QuoteType } from '@/constants';
import { QuoteFormSchemaType, quoteFormSchema } from '@/pages';
import { zodResolver } from '@hookform/resolvers/zod';
import { ContentCopyOutlined, Edit, InfoOutlined, SaveAsOutlined, SaveOutlined } from '@mui/icons-material';
import { Box, Button, Container, Grid, InputAdornment, Stack, TextField, Typography, debounce } from '@mui/material';
import { format } from 'date-fns';
import { isFunction, isNumber } from 'lodash';
import { useEffect, useMemo, useState } from 'react';
import { Controller, EventType, FormProvider, useForm } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { BasicTermsAndFeesDrawer } from './BasicTermsAndFeesDrawer.component';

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
  const [saveDrawerOpen, setSaveDrawerOpen] = useState(false);
  const [saveAsDrawerOpen, setSaveAsDrawerOpen] = useState(false);
  const [editAssetDetailsDrawerOpen, setEditAssetDetailsDrawerOpen] = useState(false);
  const [editLoanRequirementsDrawerOpen, setEditLoanRequirementsDrawerOpen] = useState(false);
  const [applicantSituationDrawerOpen, setApplicantSituationDrawerOpen] = useState(false);
  const [generatePDFDrawerOpen, setGeneratePDFDrawerOpen] = useState(false);
  const [basicTermsAndFeesDrawerOpen, setBasicTermsAndFeesDrawerOpen] = useState(false);
  const [clickedLender, setClickedLender] = useState<(QuoteResultsTableData & { paymentTerms?: string }) | undefined>();
  const isForBusiness = quote?.type === QuoteType.business;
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
        isForBusiness: isForBusiness,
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
        isForBusiness: isForBusiness,
        originationFee: '',
        customerRateReduction: '',
        preferredRate: '',
      },
    },
    values: quote,
    mode: 'onChange',
  });
  const {
    formState: { errors, isDirty },
    watch,
    handleSubmit,
    getValues,
    setValue,
  } = methods;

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
          name === 'quoteCustomisation.preferredRate') &&
        type === ('change' as EventType) &&
        isDirty;

      if (shouldSubmit) {
        debouncedHandleSubmit();
      }
    });
    return () => subscription.unsubscribe();
  }, [watch, debouncedHandleSubmit, isDirty]);

  const handleProceedToApplication = () => {
    if (!isFunction(onProceedToApplication)) return;

    if (!getValues('templateDetails.name')) {
      setValue('templateDetails.name', `Quote - ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`);
    }
    if (!getValues('templateDetails.description')) {
      setValue('templateDetails.description', ' ');
    }

    handleSubmit(onProceedToApplication)();
  };

  return (
    <FormProvider {...methods}>
      <Container maxWidth={'xl'}>
        <EditAssetDetailsDrawer
          open={editAssetDetailsDrawerOpen}
          setOpenState={setEditAssetDetailsDrawerOpen}
          onSave={onChange}
        />
        <EditLoanRequirementsDrawer
          open={editLoanRequirementsDrawerOpen}
          setOpenState={setEditLoanRequirementsDrawerOpen}
          onSave={onChange}
        />
        <EditApplicantSituationDrawer
          isForBusiness={isForBusiness}
          open={applicantSituationDrawerOpen}
          setOpenState={setApplicantSituationDrawerOpen}
          onSave={onChange}
        />
        <SaveQuoteDrawer
          name={quote?.templateDetails.name || ''}
          open={saveDrawerOpen}
          setOpenState={setSaveDrawerOpen}
          {...saveQuoteDrawerProps}
        />
        <SaveAsQuoteDrawer open={saveAsDrawerOpen} setOpenState={setSaveAsDrawerOpen} {...saveAsQuoteDrawerProps} />
        <GenerateQuotePdfDrawer
          id={quote?.id}
          name={quote?.templateDetails?.name || ''}
          isSaved={!!quote?.id}
          results={results}
          open={generatePDFDrawerOpen}
          setOpenState={setGeneratePDFDrawerOpen}
          {...generateQuotePdfDrawerProps}
        />
        <BasicTermsAndFeesDrawer
          lender={clickedLender}
          open={basicTermsAndFeesDrawerOpen}
          setOpenState={setBasicTermsAndFeesDrawerOpen}
        />
        <Stack display={'flex'} direction={'row'} justifyContent={'space-between'} marginBottom={2} marginTop={2}>
          <Box>
            <Typography variant={'h2'}>Quote Estimate</Typography>
            <Typography variant={'h4'} color="text.secondary">
              {quote?.id ? quote?.templateDetails.name || ' ' : ' '}
            </Typography>
          </Box>
          <Stack direction={'row'} spacing={1}>
            <Box>
              <Button
                variant={'outlined'}
                sx={{ marginTop: 1 }}
                startIcon={<ContentCopyOutlined />}
                onClick={() => setGeneratePDFDrawerOpen(true)}
              >
                Generate PDF
              </Button>
            </Box>
            {!quote?.template && (
              <Box>
                <Button
                  variant={'outlined'}
                  sx={{ marginTop: 1 }}
                  onClick={() => setSaveDrawerOpen(true)}
                  startIcon={<SaveOutlined />}
                >
                  Save
                </Button>
              </Box>
            )}
            {isSaved && (
              <Box>
                <Button
                  variant={'outlined'}
                  sx={{ marginTop: 1 }}
                  onClick={() => setSaveAsDrawerOpen(true)}
                  startIcon={<SaveAsOutlined />}
                >
                  Save As
                </Button>
              </Box>
            )}
            <Box>
              <Button variant={'contained'} sx={{ marginTop: 1 }} onClick={() => handleProceedToApplication()}>
                Proceed to Application
              </Button>
            </Box>
          </Stack>
        </Stack>
        <Stack direction={'row'}>
          <Box flex={1} paddingRight={2}>
            <Typography variant={'h4'} marginBottom={2}>
              Quote Customisation
            </Typography>
            <Box marginBottom={2}>
              <Grid container columnSpacing={3} rowSpacing={1}>
                <Grid item sm={12} lg={6}>
                  <FieldWrapper
                    fieldId="originationFee"
                    label="Origination Fee"
                    error={!!errors.quoteCustomisation?.originationFee}
                    errorMessage={errors.quoteCustomisation?.originationFee?.message}
                    renderField={(error) => (
                      <Controller
                        name="quoteCustomisation.originationFee"
                        render={({ field: { onChange, name, value } }) => (
                          <NumericFormat
                            fullWidth
                            customInput={TextField}
                            error={error}
                            thousandSeparator={true}
                            name={name}
                            onValueChange={(v) => {
                              onChange(v.value);
                            }}
                            variant="outlined"
                            allowNegative={false}
                            value={value}
                            InputProps={{
                              startAdornment: <InputAdornment position="start">$</InputAdornment>,
                              inputProps: { style: { textAlign: 'right' } },
                            }}
                          />
                        )}
                      />
                    )}
                  />
                </Grid>
                {isForBusiness ? (
                  <Grid item sm={12} lg={6}>
                    <FieldWrapper
                      fieldId="preferredRate"
                      label="Preferred Rate"
                      error={!!errors.quoteCustomisation?.preferredRate}
                      errorMessage={errors.quoteCustomisation?.preferredRate?.message}
                      renderField={(error) => (
                        <Controller
                          name="quoteCustomisation.preferredRate"
                          render={({ field: { onChange, name, value } }) => (
                            <NumericFormat
                              customInput={TextField}
                              error={error}
                              name={name}
                              onValueChange={(v) => {
                                onChange(v.value);
                              }}
                              variant="outlined"
                              min={0}
                              max={10}
                              allowNegative={false}
                              decimalScale={2}
                              value={value}
                              fullWidth
                              InputProps={{
                                endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                                inputProps: { style: { textAlign: 'right' } },
                              }}
                            />
                          )}
                        />
                      )}
                    />
                  </Grid>
                ) : (
                  <Grid item sm={12} lg={6}>
                    <FieldWrapper
                      fieldId="customerRateReduction"
                      label="Customer Rate Reduction"
                      error={!!errors.quoteCustomisation?.customerRateReduction}
                      errorMessage={errors.quoteCustomisation?.customerRateReduction?.message}
                      renderField={(error) => (
                        <Controller
                          name="quoteCustomisation.customerRateReduction"
                          render={({ field: { onChange, name, value } }) => (
                            <NumericFormat
                              fullWidth
                              customInput={TextField}
                              error={error}
                              name={name}
                              onValueChange={(v) => {
                                onChange(v.value);
                              }}
                              variant="outlined"
                              isAllowed={(values) => {
                                const { floatValue } = values;
                                const isLessThan100 = isNumber(floatValue) && floatValue <= 100;
                                return floatValue === undefined || isLessThan100;
                              }}
                              decimalScale={2}
                              allowNegative={false}
                              value={value}
                              InputProps={{
                                endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                                inputProps: { style: { textAlign: 'right' } },
                              }}
                            />
                          )}
                        />
                      )}
                    />
                  </Grid>
                )}
              </Grid>
            </Box>
            <Stack marginRight={3} spacing={3} marginBottom={3}>
              <Box>
                <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'} marginBottom={2}>
                  <Typography variant={'h4'}>Asset Details</Typography>
                  <Button startIcon={<Edit />} onClick={() => setEditAssetDetailsDrawerOpen(true)}>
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
                  <Button startIcon={<Edit />} onClick={() => setEditLoanRequirementsDrawerOpen(true)}>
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
                  <Button startIcon={<Edit />} onClick={() => setApplicantSituationDrawerOpen(true)}>
                    Edit
                  </Button>
                </Stack>
                {isForBusiness ? (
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
            <QuoteResultsTable
              maxHeight={650}
              results={results}
              loading={isLoading}
              onClickRow={(row) => {
                setClickedLender({
                  ...row,
                  paymentTerms: getValues('loanRequirements.paymentTerms'),
                });
                setBasicTermsAndFeesDrawerOpen(true);
              }}
            />
          </Box>
        </Stack>
      </Container>
    </FormProvider>
  );
};
