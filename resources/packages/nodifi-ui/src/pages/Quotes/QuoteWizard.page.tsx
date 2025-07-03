import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Button, Stack, Typography } from '@mui/material';
import {
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  NodifiEnumValuesIncomeVerificationMethod,
} from '@nodifi/types';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import {
  ApplicantSituationForm,
  ApplicantSituationFormCommercial,
  AssetInformationForm,
  LoanPurposeStep,
  LoanRequirementsForm,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  QuoteCustomisationForm,
  QuoteResults,
  Steps,
} from '../../components';
import { BrokerageMethods, DateFormat } from '../../constants';
import { useCreateQuote, useGenerateQuotePdf, useRunQuote, useStepper } from '../../hooks';
import { useNotifications } from '../../providers';
import {
  QuoteFormSchemaType,
  applicantSituationFormCommercialSchema,
  applicantSituationFormSchema,
  assetInformationFormSchema,
  loanRequirementsCommercialFormSchema,
  loanRequirementsFormSchema,
  quoteCustomisationFormSchema,
  quoteFormSchema,
} from '../../schemas';
import { QuoteWizardStepper, QuoteWizardSteps } from '../../types';
import { transformQuoteForMutation } from '../../utils';

export const QuoteWizardPage = () => {
  const { addNotification } = useNotifications();
  const [isForBusiness, setIsForBusiness] = useState<boolean>(false);
  const { mutate: generateQuotePdf, isLoading: generateQuotePdfIsLoading } = useGenerateQuotePdf();
  const { mutate: createQuote, isLoading: createQuoteIsLoading } = useCreateQuote();
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>(undefined);
  const runQuote = useRunQuote(formState);
  const navigate = useNavigate();
  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: undefined,
      templateDetails: {
        name: 'Lender comparison',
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
        balloon: {
          amount: '',
          method: EnumsFinancialMethod.Dollar,
          percentage: '',
        },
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
        incomeVerificationMethod: NodifiEnumValuesIncomeVerificationMethod.FullDocumentation,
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
  const { control, getValues, setValue, handleSubmit, reset, trigger, register, resetField } = methods;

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

  const handleClickConsumer = useCallback(() => {
    setValue('type', EnumsApplicationsProductType.ConsumerLoan);

    stepper.goToNext();
  }, [stepper, setValue]);

  const handleClickBusiness = useCallback(() => {
    setValue('type', EnumsApplicationsProductType.ChattelMortgageSSA);
    setIsForBusiness(true);

    stepper.goToNext();
  }, [setValue, stepper]);

  const ApplicantSituationStep = useMemo(() => {
    return !isForBusiness ? ApplicantSituationForm : ApplicantSituationFormCommercial;
  }, [isForBusiness]);

  const handleGeneratePdf = useCallback(
    (lenders: string[], name?: string, _?: string, data?: QuoteFormSchemaType) => {
      setValue('templateDetails.name', name ?? `Quote - ${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`);
      if (data) {
        createQuote(transformQuoteForMutation(data), {
          onSuccess: (quoteSetting) => {
            generateQuotePdf(
              { id: quoteSetting.id, lenders },
              {
                onSuccess: () => {
                  addNotification({
                    severity: 'success',
                    description: 'Quote PDF generated.',
                  });
                },
              }
            );
            navigate(`../${quoteSetting.id}`);
          },
        });
      }
    },
    [setValue, createQuote, generateQuotePdf, addNotification, navigate]
  );

  const handleRun = useCallback(
    (quote: QuoteFormSchemaType) => {
      setFormState(quote);
    },
    [setFormState]
  );

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        createQuote(
          transformQuoteForMutation({
            ...data,
          }),
          {
            onSuccess: (quoteSetting) => {
              navigate(`../${quoteSetting.id}`);
              addNotification({
                severity: 'success',
                description: 'Lender comparison created.',
              });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [createQuote, navigate, handleSubmit, addNotification]);

  return (
    <PageContainer size={!stepper.isCurrent(QuoteWizardSteps.quoteResults) ? 'sm' : 'xl'}>
      <PageContent>
        <FormProvider {...methods}>
          {!stepper.isCurrent(QuoteWizardSteps.quoteResults) ? (
            <Stack height={'100%'}>
              <Stack flex={1}>
                <PageHeader>
                  <NavigationBack label={'Quotes'} buttonProps={{ onClick: () => navigate('../') }} />
                  <PageTitle title={'Lender Comparison Wizard'} />

                  <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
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
                    <LoanPurposeStep onClickConsumer={handleClickConsumer} onClickBusiness={handleClickBusiness} />
                  )}

                  {stepper.isCurrent(QuoteWizardSteps.assetInformation) && (
                    <AssetInformationForm
                      control={control}
                      getValues={getValues}
                      setValue={setValue}
                      register={register}
                      resetField={resetField}
                    />
                  )}

                  {stepper.isCurrent(QuoteWizardSteps.loanRequirements) && (
                    <LoanRequirementsForm control={control} setValue={setValue} isCommercial={isForBusiness} />
                  )}

                  {stepper.isCurrent(QuoteWizardSteps.applicantSituation) && (
                    <ApplicantSituationStep control={control} setValue={setValue} />
                  )}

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
                  display={'flex'}
                  direction={'row'}
                  justifyContent={'space-between'}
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
                generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
              />
            )
          )}
        </FormProvider>
      </PageContent>

      {stepper.isCurrent(QuoteWizardSteps.quoteResults) && (
        <PageActions
          primaryAction={{
            text: 'Save',
            onClick: handleSave,
            buttonProps: {
              loading: createQuoteIsLoading || generateQuotePdfIsLoading,
            },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate('../'),
            buttonProps: {
              disabled: createQuoteIsLoading || generateQuotePdfIsLoading,
            },
          }}
        />
      )}
    </PageContainer>
  );
};
