import {
  ApplicantSituationForm,
  ApplicantSituationFormCommercial,
  AssetInformationForm,
  FieldWrapper,
  LoanRequirementsForm,
  NavigationCard,
  QuoteCustomisationForm,
  TemplateDetailsForm,
} from '@/components';
import { BrokerageMethods, loanPurposeOptions } from '@/constants';
import { useCreateQuote, useEditQuote } from '@/hooks';
import { QuoteFormSchemaType, quoteFormSchema } from '@/pages';
import { transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Add, Business, Person } from '@mui/icons-material';
import { LoadingButton } from '@mui/lab';
import { Autocomplete, Box, Button, Grid, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useNavigate } from 'react-router-dom';

export const EditQuoteTemplate = ({
  quoteTemplate,
  isNewTemplate = false,
}: {
  quoteTemplate?: QuoteFormSchemaType;
  isNewTemplate?: boolean;
}) => {
  const createQuote = useCreateQuote();
  const editQuote = useEditQuote();
  const navigate = useNavigate();
  const [loanPurpose, setLoanPurpose] = useState<'personal' | 'business'>('personal');
  const [isForBusiness, setIsForBusiness] = useState(false);
  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: undefined,
      templateDetails: {
        name: '',
        description: '',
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
        isForBusiness: false,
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
        isForBusiness: false,
        originationFee: '',
        customerRateReduction: '',
        preferredRate: '',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    mode: 'onChange',
    values: quoteTemplate,
  });
  const { handleSubmit, getValues, setValue, resetField, trigger } = methods;

  const setFormLoanPurpose = useCallback(
    (isForBusiness: boolean) => {
      setValue('loanRequirements.isForBusiness', isForBusiness);
      setValue('quoteCustomisation.isForBusiness', isForBusiness);

      if (isForBusiness) {
        setValue('type', 'business');
        resetField('applicantSituationCommercial');
      } else {
        setValue('type', 'personal');
        resetField('applicantSituation');
      }

      setIsForBusiness(isForBusiness);
    },
    [setValue, resetField, setIsForBusiness]
  );

  useEffect(() => {
    if (quoteTemplate?.type === 'business') {
      setIsForBusiness(true);
      setLoanPurpose('business');
      return;
    }

    setLoanPurpose('personal');
    setIsForBusiness(false);
  }, [quoteTemplate]);

  const handleSave = async () => {
    isForBusiness ? setValue('type', 'business') : setValue('type', 'personal');
    trigger();
    handleSubmit(saveTemplate, (errors) => console.log(errors))();
  };

  const saveTemplate = async (data: QuoteFormSchemaType) => {
    let id;

    if (isNewTemplate) {
      const response = await createQuote.mutateAsync(transformQuoteForMutation(data, true));
      id = response.id;
    } else {
      const response = await editQuote.mutateAsync(transformQuoteForMutation(data, true));
      id = response.id;
    }

    navigate(`/quotes/${id}`);
  };

  const applicantSituation = useMemo(() => {
    return isForBusiness ? <ApplicantSituationFormCommercial /> : <ApplicantSituationForm />;
  }, [isForBusiness]);

  return (
    <FormProvider {...methods}>
      <>
        <Stack display={'flex'} direction={'row'} justifyContent={'space-between'} marginBottom={2} marginTop={6}>
          <Box>
            <Box marginBottom={1}>
              <Link to={'/quotes/create'}>
                <Button variant={'contained'}>Back</Button>
              </Link>
            </Box>
            <Typography variant={'h2'}>Edit Template</Typography>
          </Box>
          <NavigationCard
            title={getValues('templateDetails.name') || 'Template Name'}
            description={getValues('templateDetails.description') || 'Template Description'}
            sx={{ minWidth: 280, maxWidth: 400, pointerEvents: 'none' }}
            icon={isForBusiness ? Business : Person}
            noWrapText
          />
        </Stack>

        <Box marginBottom={6}>
          <Typography variant={'h3'} marginBottom={3}>
            Template Details
          </Typography>
          <Grid container columnSpacing={3} rowSpacing={1}>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="loanPurpose"
                label="Loan Purpose"
                renderField={() => (
                  <Autocomplete
                    id="loanPurpose"
                    disableClearable
                    disabled={!!quoteTemplate}
                    onChange={(_, data) => {
                      setFormLoanPurpose(data.value === 'business');
                      setLoanPurpose(data.value);
                    }}
                    value={loanPurposeOptions.find((o) => o.value === loanPurpose)}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={loanPurposeOptions}
                    renderInput={(params) => <TextField {...params} variant="outlined" />}
                  />
                )}
              ></FieldWrapper>
            </Grid>
          </Grid>
          <TemplateDetailsForm />
        </Box>
        <Box marginBottom={6}>
          <Typography variant={'h3'} marginBottom={3}>
            Asset Information
          </Typography>
          <AssetInformationForm />
        </Box>
        <Box marginBottom={6}>
          <Typography variant={'h3'} marginBottom={3}>
            Loan Requirements
          </Typography>
          <LoanRequirementsForm isForBusiness={isForBusiness} />
        </Box>
        <Box marginBottom={6}>
          <Typography variant={'h3'} marginBottom={3}>
            Applicant Situation
          </Typography>
          {applicantSituation}
        </Box>
        <Box marginBottom={2}>
          <Typography variant={'h3'} marginBottom={3}>
            Quote Customisation
          </Typography>
          <QuoteCustomisationForm isForBusiness={isForBusiness} />
        </Box>
        <Stack flexDirection={'row-reverse'} marginBottom={3}>
          <LoadingButton
            loading={createQuote.isLoading}
            loadingPosition="start"
            startIcon={<Add />}
            variant="contained"
            onClick={handleSave}
          >
            Save Template
          </LoadingButton>
        </Stack>
      </>
    </FormProvider>
  );
};
