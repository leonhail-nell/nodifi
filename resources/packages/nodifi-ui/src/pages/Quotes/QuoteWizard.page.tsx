import {
  ApplicantSituationForm,
  ApplicantSituationFormCommercial,
  AssetInformationForm,
  LoanPurposeStep,
  LoanRequirementsForm,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  QuoteCustomisationForm,
  QuoteResults,
  Steps,
} from '@/components';
import { BrokerageMethods, DateFormat } from '@/constants';
import { useCreateQuote, useGenerateQuotePdf, useRunQuote, useStepper } from '@/hooks';
import { QuoteWizardStepper, QuoteWizardSteps } from '@/pages';
import {
  QuoteFormSchemaType,
  applicantSituationFormCommercialSchema,
  applicantSituationFormSchema,
  assetInformationFormSchema,
  loanRequirementsCommercialFormSchema,
  loanRequirementsFormSchema,
  quoteCustomisationFormSchema,
  quoteFormSchema,
} from '@/schemas';
import { transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Button, Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const QuoteWizardPage = () => {
  const [isForBusiness, setIsForBusiness] = useState<boolean>(false);
  const generateQuotePdf = useGenerateQuotePdf();
  const createQuote = useCreateQuote();
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>(undefined);
  const runQuote = useRunQuote(formState);
  const navigate = useNavigate();
  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: undefined,
      templateDetails: {
        name: 'New Quote',
        description: `Created: ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      },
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
        customerRateReduction: '0',
        preferredRate: '',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    mode: 'onChange',
  });
  const { getValues, setValue, handleSubmit, reset, trigger } = methods;

  const validateAssetInformationStep = () => {
    trigger('assetInformation');
    const { success } = assetInformationFormSchema.safeParse(getValues('assetInformation'));
    return success;
  };

  const validateLoanRequirementStep = (isForBusiness?: boolean) => {
    trigger('loanRequirements');
    if (isForBusiness) {
      const { success } = loanRequirementsCommercialFormSchema.safeParse(getValues('loanRequirements'));
      return success;
    }
    const { success } = loanRequirementsFormSchema.safeParse(getValues('loanRequirements'));
    return success;
  };

  const validateApplicantSituationStep = (isForBusiness?: boolean) => {
    if (isForBusiness) {
      trigger('applicantSituationCommercial');
      const { success } = applicantSituationFormCommercialSchema.safeParse(getValues('applicantSituationCommercial'));
      return success;
    }
    trigger('applicantSituation');
    const { success } = applicantSituationFormSchema.safeParse(getValues('applicantSituation'));
    return success;
  };

  const validateQuoteCustomisationStep = () => {
    trigger('quoteCustomisation');
    const response = quoteCustomisationFormSchema.safeParse(getValues('quoteCustomisation'));
    return response.success;
  };

  const stepper = useStepper<QuoteWizardStepper>({
    loanPurpose: {
      name: 'Loan Purpose',
      description: 'What type of loan are you looking for?',
      isValid: () => true,
      back: () => navigate('/quotes/create'),
    },
    assetInformation: {
      name: 'Asset Information',
      description: 'Describe the asset.',
      back: () => {
        reset();
        setIsForBusiness(false);
      },
      isValid: () => validateAssetInformationStep(),
    },
    loanRequirements: {
      name: 'Loan Requirements',
      description: 'Please enter the parameters for the loan. ',
      isValid: (isForBusiness) => validateLoanRequirementStep(isForBusiness),
    },
    applicantSituation: {
      name: 'Applicant Situation',
      description: 'Please provide some details about the applicant.',
      isValid: (isForBusiness) => validateApplicantSituationStep(isForBusiness),
    },
    quoteCustomisation: {
      name: 'Quote Customisation',
      description: 'Configure the requirements for your quote.',
      isValid: () => validateQuoteCustomisationStep(),
      onNext: () => handleSubmitWizard(),
    },
    quoteResults: {
      name: 'Quote Results',
      isValid: async () => true,
    },
  });

  const handleRunQuote = useCallback(
    (data: QuoteFormSchemaType) => {
      setFormState(data);
      stepper.goToNext();
    },
    [stepper]
  );

  const handleSubmitWizard = async () => {
    if (await stepper.current.isValid(isForBusiness)) {
      await handleSubmit(handleRunQuote, (errors) => console.error('Form errors: ', errors))();
    }
  };

  const handleBack = useCallback(async () => {
    if (stepper.current.back) {
      stepper.current.back();
    }

    stepper.goToPrevious();
  }, [stepper]);

  const handleNext = useCallback(async () => {
    if (stepper.current.onNext) {
      stepper.current.onNext();
      return;
    }

    if (await stepper.current.isValid(isForBusiness)) {
      stepper.goToNext();
    }
  }, [stepper, isForBusiness]);

  const handleClickPersonal = useCallback(() => {
    setValue('type', 'personal');

    stepper.goToNext();
  }, [stepper, setValue]);

  const handleClickBusiness = useCallback(() => {
    setValue('type', 'business');
    setIsForBusiness(true);

    stepper.goToNext();
  }, [setValue, stepper]);

  const ApplicantSituationStep = useMemo(() => {
    return !isForBusiness ? ApplicantSituationForm : ApplicantSituationFormCommercial;
  }, [isForBusiness]);

  const handleGeneratePdf = async (lenders: string[], name?: string, id?: string) => {
    let quoteSetting;

    if (!id) {
      setValue('templateDetails.name', name ?? `Quote - ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`);
      quoteSetting = await createQuote.mutateAsync(transformQuoteForMutation(getValues()));
    }

    if (quoteSetting) {
      await generateQuotePdf.mutateAsync({ id: quoteSetting.id, lenders });
      navigate(`../${quoteSetting.id}`);
    }
  };

  const handleRun = useCallback(
    (quote: QuoteFormSchemaType) => {
      setFormState(quote);
    },
    [setFormState]
  );

  const handleSave = useCallback(
    async (quote: QuoteFormSchemaType) => {
      const quoteSetting = await createQuote.mutateAsync(transformQuoteForMutation(quote));

      navigate(`../${quoteSetting.id}`);
    },
    [createQuote, navigate]
  );

  const handleProceedToApplication = useCallback(
    async (quote: QuoteFormSchemaType) => {
      const quoteSetting = await createQuote.mutateAsync(transformQuoteForMutation(quote));

      navigate(`../applications/startapp/${quoteSetting.id}`);
      navigate(0);
    },
    [createQuote, navigate]
  );

  return (
    <FormProvider {...methods}>
      {!stepper.isCurrent(QuoteWizardSteps.quoteResults) ? (
        <PageContainer size="sm">
          <Stack height="100%">
            <Stack flex={1}>
              <PageHeader>
                <NavigationBack label="Quotes" buttonProps={{ onClick: () => navigate(`../`) }} />
                <PageTitle title="Quote Estimate" />

                <Stack direction="row" justifyContent="space-between" alignItems="center">
                  <Typography variant={'h3'} sx={{ color: (theme) => theme.palette.text.secondary }}>
                    {stepper.current.name}
                  </Typography>
                  <Box width={220}>
                    <Steps steps={5} index={stepper.index} />
                  </Box>
                </Stack>
                <Typography mt={2} variant={'body1'}>
                  {stepper.current.description}
                </Typography>
              </PageHeader>

              <Stack spacing={4}>
                {stepper.isCurrent(QuoteWizardSteps.loanPurpose) && (
                  <LoanPurposeStep onClickPersonal={handleClickPersonal} onClickBusiness={handleClickBusiness} />
                )}

                {stepper.isCurrent(QuoteWizardSteps.assetInformation) && <AssetInformationForm />}

                {stepper.isCurrent(QuoteWizardSteps.loanRequirements) && <LoanRequirementsForm />}

                {stepper.isCurrent(QuoteWizardSteps.applicantSituation) && <ApplicantSituationStep />}

                {stepper.isCurrent(QuoteWizardSteps.quoteCustomisation) && <QuoteCustomisationForm />}
              </Stack>
            </Stack>

            {!stepper.isCurrent(QuoteWizardSteps.loanPurpose) && (
              <Stack
                sx={{
                  borderTop: 1,
                  borderColor: 'divider',
                }}
                mt={2}
                pt={2}
                display="flex"
                direction="row"
                justifyContent="space-between"
              >
                <Button tabIndex={-1} onClick={handleBack} variant={'light'}>
                  Back
                </Button>
                <Button onClick={handleNext} variant={'contained'}>
                  Next
                </Button>
              </Stack>
            )}
          </Stack>
        </PageContainer>
      ) : (
        stepper.isCurrent(QuoteWizardSteps.quoteResults) &&
        formState && (
          <QuoteResults
            quote={runQuote.data}
            results={runQuote.data?.results}
            isLoading={runQuote.isFetching}
            onChange={handleRun}
            isWizard
            isForBusiness={isForBusiness}
            onProceedToApplication={handleProceedToApplication}
            generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
            saveQuoteDrawerProps={{ onSave: handleSave }}
            saveAsQuoteDrawerProps={{ onSave: () => undefined }}
          />
        )
      )}
    </FormProvider>
  );
};
