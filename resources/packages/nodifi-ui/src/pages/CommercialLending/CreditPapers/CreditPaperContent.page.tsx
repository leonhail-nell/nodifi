import {
  BrokerContactDetailsForm,
  BusinessDetailsForm,
  BusinessStructureTreeForm,
  ClientOverviewForm,
  ConsolidatedGroupForm,
  ContentLoader,
  CoverPageForm,
  CreditPaperNameForm,
  FeasibilityForm,
  FormulasForm,
  PageActions,
  PageContainer,
  PageContent,
  PageFooter,
  PageHeader,
  PeopleDetailsForm,
  ProposedScenarioForm,
  PurposeForm,
  TableOfContentsForm,
  UnsavedChangesDialog,
} from '@/components';
import { useCreditPaper, useGetTheme, useRoleTree, useUpdateCreditPaper } from '@/hooks';
import { useNotifications } from '@/providers';
import { CreditPaperContentSchemaType, creditPaperContentSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Typography } from '@mui/material';
import { ReactElement, useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const CreditPaperContent = (): ReactElement => {
  const navigate = useNavigate();
  const { application, creditPaper } = useParams();
  const { data: themeData, isLoading: themeDataLoading } = useGetTheme(true);
  const { data: roleTreeData, isLoading: roleTreeDataLoading } = useRoleTree(application);
  const { data: creditPaperData, isLoading: creditPaperIsLoading } = useCreditPaper(application, creditPaper, {
    useErrorBoundary: true,
  });
  const { mutate: updateCreditPaper, isLoading: isUpdatingCreditPaper } = useUpdateCreditPaper();
  const { addNotification } = useNotifications();

  const methods = useForm<CreditPaperContentSchemaType>({
    resolver: zodResolver(creditPaperContentSchema),
    defaultValues: {
      name: '',
      coverPage: {
        enabled: true,
        expanded: true,
        title: '',
        subtitle: '',
        documentColour: '',
      },
      tableOfContents: {
        enabled: true,
        pageBreak: true,
        expanded: true,
      },
      brokerContactDetails: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        people: [],
        group: {
          id: '',
          name: '',
          phone: '',
          email: '',
          address: '',
          abn: '',
        },
      },
      purpose: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        content: '',
      },
      clientOverview: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        showPrimaryBorrowerDetails: false,
        showBusinessBackground: false,
        showManagementExperience: false,
        businessBackground: '',
        managementExperience: '',
      },
      consolidatedGroup: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        financialScorecard: false,
        profitability: false,
        cashFlow: false,
        fundingAndDebtServicing: false,
        businessValue: false,
        industryAnalysis: false,
        observations: false,
      },
      businessStructureTree: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        structures: [],
      },
      proposedScenario: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        scenario: '',
        entitySummary: true,
        sourceAndFunds: true,
        debtServicingRatios: true,
        commentary: true,
        facilitiesDetailsBreakdown: true,
      },
      businessDetails: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        businesses: [],
      },
      feasibility: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        businesses: [],
        people: [],
      },
      peopleDetails: {
        enabled: true,
        pageBreak: true,
        expanded: true,
        people: [],
      },
      formulas: {
        enabled: true,
        expanded: true,
      },
    },
    mode: 'onBlur',
    ...(creditPaperData && {
      values: {
        ...creditPaperData,
        coverPage: {
          ...creditPaperData.coverPage,
          title: creditPaperData.coverPage.title || 'Finance Submission',
          subtitle: creditPaperData.coverPage.subtitle || `Prepared for ${roleTreeData?.structures[0]?.entity.name}`,
          documentColour: creditPaperData.coverPage.documentColour || themeData?.primaryColour || '#000000',
        },
      },
    }),
  });

  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateCreditPaper(
          { application, creditPaper, data },
          {
            onSuccess: () => {
              addNotification({
                title: 'Credit paper content saved',
                severity: 'success',
              });

              return navigate('../../');
            },
            onError: () => addNotification({ title: 'Failed to save credit paper content', severity: 'error' }),
          }
        );
      },
      (errors) => console.warn('Form errors: ', errors)
    )();
  }, [application, creditPaper, updateCreditPaper, addNotification, navigate, handleSubmit]);

  if (creditPaperIsLoading || themeDataLoading || roleTreeDataLoading) {
    return <ContentLoader isLoading />;
  }

  return (
    <>
      <UnsavedChangesDialog shouldBlock={false} onNavigate={handleSave} />

      <PageContainer size={'lg'} disableGutters={false}>
        <PageHeader>
          <Typography variant={'h2'}>Content</Typography>
          <Typography variant={'body1'}>
            Customise the content to be included in the credit paper, you can add your own blocks of content or use the
            guided wizard to quickly populate the document.
          </Typography>
        </PageHeader>

        <PageContent>
          <Box sx={{ paddingBottom: 2 }}>
            <Typography variant={'h3'}>Document Setup</Typography>
          </Box>

          <FormProvider {...methods}>
            <CreditPaperNameForm />
            <CoverPageForm
              defaults={{
                title: 'Finance Submission',
                subtitle: `Prepared for ${roleTreeData?.structures[0]?.entity.name}`,
                documentColour: themeData?.primaryColour || '#000000',
              }}
            />
            <TableOfContentsForm />
            <BrokerContactDetailsForm brokerContactDetails={creditPaperData?.brokerContactDetails} />
            <PurposeForm />
            <ClientOverviewForm />
            {roleTreeData?.hasConsolidatedGroup && <ConsolidatedGroupForm />}
            <BusinessStructureTreeForm />
            <ProposedScenarioForm />
            <BusinessDetailsForm />
            <FeasibilityForm />
            <PeopleDetailsForm />
            <FormulasForm />
          </FormProvider>
        </PageContent>

        <PageFooter>
          <PageActions
            primaryAction={{
              text: 'Save',
              onClick: handleSave,
              buttonProps: {
                loading: isUpdatingCreditPaper,
              },
            }}
            secondaryAction={{ text: 'Cancel', onClick: () => navigate('../') }}
          />
        </PageFooter>
      </PageContainer>
    </>
  );
};
