import {
  ApplicantSituationForm,
  ApplicantSituationFormCommercial,
  AssetInformationForm,
  LoanPurposeStep,
  LoanRequirementsForm,
  QuoteCustomisationForm,
  QuoteResults,
  Steps,
  applicantSituationFormCommercialSchema,
  applicantSituationFormSchema,
  assetInformationFormSchema,
  loanRequirementsFormSchema,
  quoteCustomisationFormSchema,
} from '@/components';
import { BrokerageMethods, DateFormat } from '@/constants';
import { useCreateQuote, useGenerateQuotePdf, useRunQuote, useStepper } from '@/hooks';
import { QuoteFormSchemaType, QuoteWizardStepper, QuoteWizardSteps, quoteFormSchema } from '@/pages';
import { transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Button, Container, Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { isFunction } from 'lodash';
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
        name: 'Quote',
        description: `Created: ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      },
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

  const validateLoanRequirementStep = () => {
    trigger('loanRequirements');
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
      isValid: () => validateLoanRequirementStep(),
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
      await handleSubmit(handleRunQuote)();
    }
  };

  const handleBack = useCallback(async () => {
    if (stepper.current.back) {
      stepper.current.back();
    }

    stepper.goToPrevious();
  }, [stepper]);

  const handleNext = useCallback(async () => {
    if (isFunction(stepper.current.onNext)) {
      stepper.current.onNext();
      return;
    }

    if (await stepper.current.isValid(isForBusiness)) {
      stepper.goToNext();
    }
  }, [stepper, isForBusiness]);

  const handleClickPersonal = useCallback(() => {
    setValue('quoteCustomisation.isForBusiness', false);
    setValue('loanRequirements.isForBusiness', false);
    setValue('type', 'personal');

    stepper.goToNext();
  }, [stepper, setValue]);

  const handleClickBusiness = useCallback(() => {
    setValue('type', 'business');
    setValue('quoteCustomisation.isForBusiness', true);
    setValue('loanRequirements.isForBusiness', true);
    setIsForBusiness(true);

    stepper.goToNext();
  }, [setValue, stepper]);

  const applicantSituationStep = useMemo(() => {
    return !isForBusiness ? <ApplicantSituationForm /> : <ApplicantSituationFormCommercial />;
  }, [isForBusiness]);

  const handleGeneratePdf = async (lenders: string[], name?: string, id?: number) => {
    let quoteSetting;

    if (!id) {
      setValue('templateDetails.name', name ?? `Quote - ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`);
      quoteSetting = await createQuote.mutateAsync(transformQuoteForMutation(getValues()));
    }

    if (quoteSetting) {
      await generateQuotePdf.mutateAsync({ id: quoteSetting.id, lenders });
      navigate(`../quotes/${quoteSetting.id}`);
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

      navigate(`../quotes/${quoteSetting.id}`);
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
        <Container maxWidth={'md'}>
          <Stack flexDirection={'row'} justifyContent={'space-between'} marginTop={6} marginBottom={4}>
            <Typography variant={'h2'}>Quote Estimate</Typography>
          </Stack>
          <Stack display={'flex'} direction={'row'} justifyContent={'space-between'} marginBottom={4}>
            <Box>
              <Typography variant={'h4'}>{stepper.current.name}</Typography>
              <Typography variant={'body1'}>{stepper.current.description}</Typography>
            </Box>
            <Steps steps={5} index={stepper.index} />
          </Stack>
          {stepper.isCurrent(QuoteWizardSteps.loanPurpose) && (
            <LoanPurposeStep onClickPersonal={handleClickPersonal} onClickBusiness={handleClickBusiness} />
          )}
          {stepper.isCurrent(QuoteWizardSteps.assetInformation) && <AssetInformationForm />}
          {stepper.isCurrent(QuoteWizardSteps.loanRequirements) && (
            <LoanRequirementsForm isForBusiness={isForBusiness} />
          )}
          {stepper.isCurrent(QuoteWizardSteps.applicantSituation) && applicantSituationStep}
          {stepper.isCurrent(QuoteWizardSteps.quoteCustomisation) && (
            <QuoteCustomisationForm isForBusiness={isForBusiness} />
          )}
          <Stack marginY={5} display={'flex'} direction={'row'} justifyContent={'space-between'}>
            <Button onClick={handleBack} variant={'contained'}>
              Back
            </Button>
            <Button onClick={handleNext} variant={'contained'}>
              Next
            </Button>
          </Stack>
        </Container>
      ) : (
        stepper.isCurrent(QuoteWizardSteps.quoteResults) &&
        formState && (
          <QuoteResults
            quote={runQuote.data}
            results={runQuote.data?.results}
            isLoading={runQuote.isFetching}
            onChange={handleRun}
            isForBusiness={isForBusiness}
            onProceedToApplication={handleProceedToApplication}
            generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
            saveQuoteDrawerProps={{ onSave: handleSave }}
            saveAsQuoteDrawerProps={{ onSaveAs: () => undefined }}
          />
        )
      )}
    </FormProvider>
  );
};
