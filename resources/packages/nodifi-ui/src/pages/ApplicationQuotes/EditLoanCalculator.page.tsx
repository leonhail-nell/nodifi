import {
  AmortisationCalculator,
  ApplicationQuotePreferenceType,
  ApplicationQuoteSetPreferencesDrawer,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AmortisationCalculatorType, Modal } from '@/constants';
import {
  StructuredPaymentPeriodsRequest,
  useAmortisationCalculator,
  useApplication,
  useGetAmortisationCalculator,
  useModal,
  useStructuredPaymentPeriods,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { AmortisationCalculatorFormSchemaType, amortisationCalculatorFormSchema } from '@/schemas';
import {
  EnablementEnumsComplianceDocumentType,
  EnumsFinancialMethod,
  EnumsLenderSlug,
  TypeOfEnumsLenderSlug,
} from '@/types/enums';
import { isLender } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, ButtonGroup, ListItemText, Menu, MenuItem, Stack } from '@mui/material';
import { ArrowDropDownIcon } from '@mui/x-date-pickers';
import { MouseEvent, useCallback, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditLoanCalculator = () => {
  const { application: applicationId } = useParams();
  const { data: application } = useApplication(applicationId);
  const [, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [lender, setLender] = useState<TypeOfEnumsLenderSlug>(EnumsLenderSlug.Other);
  const [preferenceType, setPreferenceType] = useState<ApplicationQuotePreferenceType>('primary');
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  // Comment out until integration has been completed we don't want to overwrite the app loan calculator
  // const { mutate: storeAmortisationCalculator } = useStoreAmortisationCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(); // Removed formData until integration has been completed
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);
  const {
    data: storedCalculator,
    isSuccess: storedCalculatorIsSuccess,
    isFetching: storedCalculatorIsFetching,
  } = useGetAmortisationCalculator(applicationId);
  // Comment out until integration has been completed we don't want to overwrite the app loan calculator
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const [openPreferencesModal] = useModal(Modal.ApplicationQuotePreferencesDrawer);

  const methods = useForm<AmortisationCalculatorFormSchemaType>({
    resolver: zodResolver(amortisationCalculatorFormSchema),
    mode: 'onBlur',
    defaultValues: {
      name: 'Loan Calculator',
      type: AmortisationCalculatorType.ChattelMortgageSSA,
      estimatedSettlementDate: new Date(),
      purchaseAmount: '',
      cashDeposit: '',
      tradeInAmount: '',
      payoutAmount: '',
      paymentTerms: 'In Arrears',
      term: '60',
      paymentFrequency: 'Monthly',
      wholesaleRate: '6.00',
      fuelEfficient: false,
      isCarLoan: false,
      isGstExempt: false,
      gstFreeAmount: '',
      loanReason: '',
      lctApplies: false,
      purchaseAmountExGst: '',
      balloon: {
        method: EnumsFinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      upfrontFees: '',
      financedFees: '',
      monthlyFee: '',
      brokerage: {
        method: EnumsFinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      regularRepaymentAdjustment: '',
      itcApplies: false,
      structuredPayments: [],
    },
    ...(storedCalculatorIsSuccess && { values: storedCalculator }),
  });
  const { handleSubmit, reset, setValue } = methods;

  const handleCalculate = useCallback(() => {
    handleSubmit(
      (data) => {
        // Clear the regular repayment adjustment when we run a new calculation so it doesn't break results
        setFormData({
          ...data,
          regularRepaymentAdjustment: '',
        });

        reset(
          {
            ...data,
            regularRepaymentAdjustment: '',
          },
          { keepValues: false }
        );
      },
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit, reset]);

  const handleSave = useCallback(() => {
    if (!applicationId) return;

    // Comment out until integration has been completed we don't want to overwrite the app loan calculator
    // storeAmortisationCalculator(
    //   {
    //     application,
    //     type: CalculatorsEnumsCalculatorType.AmortisationCalculator,
    //     input: getValues(),
    //   },
    //   {
    //     onSuccess: () =>
    //       addNotification({
    //         title: 'Saved loan calculator',
    //         severity: 'success',
    //       }),
    //     onError: () =>
    //       addNotification({
    //         title: 'Failed to save loan calculator',
    //         severity: 'error',
    //       }),
    //   }
    // );
  }, [applicationId]);

  const handleSetRegularRepayment = useCallback(
    (regularRepayment: string) => {
      setValue('regularRepaymentAdjustment', regularRepayment);

      // Comment out until integration has been completed we don't want to overwrite the app loan calculator
      // handleSubmit(
      //   (data) => {
      //     setFormData(data);
      //     handleSave();
      //     reset(data, { keepValues: false });
      //   },
      //   (errors) => console.warn('Form errors:', errors)
      // )();
    },
    [setValue]
  );

  const handleOpenMenu = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      setAnchorEl(e.currentTarget);
    },
    [setAnchorEl]
  );

  const handleCloseMenu = useCallback(() => {
    setAnchorEl(null);
  }, [setAnchorEl]);

  const handleExportCsv = useCallback(() => {
    console.log('Export CSV.');
  }, []);

  const handleSetPrimaryPreference = useCallback(() => {
    if (application?.loan?.lender?.slug && isLender(application?.loan?.lender?.slug)) {
      setLender(application?.loan?.lender?.slug);
      setPreferenceType('primary');
      openPreferencesModal();
      return;
    }

    addNotification({
      severity: 'error',
      description: 'A lender must be set on the loan before setting a preference.',
    });
  }, [setPreferenceType, openPreferencesModal, setLender, addNotification, application]);

  const handleSetSecondaryPreference = useCallback(() => {
    if (application?.loan?.lender?.slug && isLender(application?.loan?.lender?.slug)) {
      setLender(application?.loan?.lender?.slug);
      setPreferenceType('secondary');
      openPreferencesModal();
      handleCloseMenu();
      return;
    }

    addNotification({
      severity: 'error',
      description: 'A lender must be set on the loan before setting a secondary preference.',
    });
  }, [setPreferenceType, openPreferencesModal, handleCloseMenu, setLender, addNotification, application]);

  const results = calculatedResults || storedCalculator?.results;

  return (
    <>
      <PageContainer size={'xl'} disableGutters={false}>
        <PageHeader>
          <NavigationBack label="Quotes" to=".." />

          <PageTitle
            title="Loan Calculator"
            actions={
              <Stack direction="row" spacing={1}>
                <Button variant="light" onClick={handleExportCsv}>
                  Export CSV
                </Button>
                <ButtonGroup variant="contained" color="primary">
                  <Button onClick={handleSetPrimaryPreference}>Set Primary Preference</Button>
                  {application?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid && (
                    <Button size="small" onClick={handleOpenMenu}>
                      <ArrowDropDownIcon />
                    </Button>
                  )}
                </ButtonGroup>
              </Stack>
            }
          />
        </PageHeader>

        <PageContent isLoading={storedCalculatorIsFetching}>
          <AmortisationCalculator
            results={results}
            onCalculate={handleCalculate}
            onSetRegularRepayment={handleSetRegularRepayment}
            onSetStructuredPayments={(d) => setStructuredPayments(d)}
            structuredPaymentPeriods={structuredPaymentPeriods}
            isFetching={isFetching}
            isError={isError}
            {...methods}
          />
        </PageContent>

        <PageActions
          primaryAction={{
            text: 'Save',
            onClick: handleSave,
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate('../'),
          }}
        />
      </PageContainer>

      <Menu
        open={Boolean(anchorEl)}
        anchorEl={anchorEl}
        onClose={handleCloseMenu}
        anchorOrigin={{
          vertical: 'bottom',
          horizontal: 'right',
        }}
        transformOrigin={{
          vertical: 'top',
          horizontal: 'right',
        }}
      >
        <MenuItem onClick={handleSetSecondaryPreference}>
          <ListItemText>Set Secondary Preference</ListItemText>
        </MenuItem>
      </Menu>

      <ApplicationQuoteSetPreferencesDrawer
        lender={lender}
        preferenceType={preferenceType}
        preferenceFor={
          application?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid ? 'bid' : 'cpdd'
        }
      />
    </>
  );
};
