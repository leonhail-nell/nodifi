import { zodResolver } from '@hookform/resolvers/zod';
import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import Refresh from '@mui/icons-material/Refresh';
import { Alert, Box, Button, Container, Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { CalculatorsFinancialScorecardsEnumsDataType } from '@nodifi/types';
import {
  ContentLoader,
  financialDocumentImportFormSchema,
  FinancialDocumentImportFormSchemaType,
  FinancialScorecardImportYearForm,
  FinancialScorecardMappingTable,
  FormulaDrawer,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  UploadFiles,
  useApplyFinancialScorecardImport,
  useEditFinancialScorecardCalculator,
  useGetFinancialScorecardCalculator,
  useImportFinancialScorecard,
  useModal,
  useNode,
  useNotifications,
  useStepper,
  useValidatedParams,
} from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import { Fragment, useCallback, useEffect, useMemo, useState } from 'react';
import { useFieldArray, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { addScorecardToCalculator, findScorecardPathForValue } from './financialDocumentImport';

const FinancialDocumentImport = () => {
  const { application, structure, node } = useValidatedParams(['application', 'structure', 'node']);
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const { goTo: changeState, isCurrent: isState } = useStepper({
    uploading: {},
    processing: {},
    processingError: {},
    mapping: {},
    mappingError: {},
  });

  const { data: nodeData, isLoading: isNodeLoading } = useNode(application, node, { throwOnError: true });
  const calculator = useMemo(() => nodeData?.meta.financialScorecardId, [nodeData]);

  const [formData, setFormData] = useState<FinancialDocumentImportFormSchemaType>();
  const { data: scorecardData, isFetching: isAppliedScorecardFetching } = useApplyFinancialScorecardImport(
    application,
    calculator,
    formData
  );

  const { mutate: importFinancialScorecard, error: importError } = useImportFinancialScorecard();
  const { mutate: editCalculator, isPending: isEditCalculatorPending } = useEditFinancialScorecardCalculator();
  const { data: calculatorData } = useGetFinancialScorecardCalculator(application, calculator);

  const { setValue, watch, handleSubmit, control } = useForm<FinancialDocumentImportFormSchemaType>({
    resolver: zodResolver(financialDocumentImportFormSchema),
    defaultValues: {
      years: [],
    },
  });
  const years = watch('years');
  const { fields } = useFieldArray({
    name: 'years',
    control,
  });

  const [selectedYear, setSelectedYear] = useState<string>('');
  const selectedYearData = useMemo(() => years?.find((year) => year.year === selectedYear), [selectedYear, years]);
  const calculatedForYear = useMemo(() => {
    const period = [
      ...(scorecardData?.periods ?? []),
      // The collected periods are actually returned as an object keyed by
      // year. We just want the values here.
      ...Object.values(scorecardData?.collectedPeriods ?? []),
    ].find((period) => period.year === selectedYearData?.mappedYear);

    return scorecardData && !!period
      ? {
          ...scorecardData,
          periods: [period],
        }
      : undefined;
  }, [selectedYearData?.mappedYear, scorecardData]);

  const isImportDisabled = useMemo(() => {
    return !nodeData || !calculatorData || !scorecardData;
  }, [nodeData, calculatorData, scorecardData]);

  const handleDocumentUpload = useCallback(
    (file: File) => {
      importFinancialScorecard(
        { application, file },
        {
          onSuccess: (data) => {
            setValue(
              'years',
              data.years.map((year) => ({
                ...year,
                mappedYear: year.year,
                mappedNumberOfMonths: '12',
                mappedDataType: CalculatorsFinancialScorecardsEnumsDataType.Finalised,
              }))
            );
            setSelectedYear(data.years[0]?.year);
            changeState('mapping');
          },
          onError: () => {
            changeState('processingError');
          },
        }
      );

      changeState('processing');
    },
    [application, changeState, importFinancialScorecard, setValue]
  );

  const handleNavigateBack = useCallback(
    () =>
      navigate(
        paths.applications.application.commercial.discovery.roleTree.structure.node.financialData.href(
          application,
          structure,
          node
        )
      ),
    [navigate, application, structure, node]
  );

  const handleApplyMappings = useCallback(() => {
    if (!nodeData || !calculatorData || !scorecardData) {
      throw new Error('The data required to apply scorecard mappings is not present.');
    }

    editCalculator(
      {
        application,
        calculator,
        data: addScorecardToCalculator(scorecardData, calculatorData),
      },
      {
        onSuccess: handleNavigateBack,
        onError: (error) =>
          addNotification({
            description: getServerError(error) || 'Failed to auto-fill the financial scorecard.',
            severity: 'error',
          }),
      }
    );
  }, [
    nodeData,
    editCalculator,
    scorecardData,
    calculatorData,
    application,
    calculator,
    handleNavigateBack,
    addNotification,
  ]);

  // When the form is updated, we save valid form state so that it may be
  // used to request calculated scorecard data.
  useEffect(() => {
    const { unsubscribe } = watch(() => {
      handleSubmit((data) => {
        setFormData(data);
      })();
    });

    return unsubscribe;
  }, [watch, handleSubmit]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={'Application'} onClick={handleNavigateBack} />}
          title="Import Financial Data"
          endAdornment={
            <PageTitleActionButtons
              actions={[
                {
                  label: 'View Formulas',
                  onClick: openFormulas,
                  startIcon: HelpOutlineOutlinedIcon,
                  variant: 'text',
                },
              ]}
            />
          }
        />
      </PageHeader>

      <PageContent isLoading={isNodeLoading}>
        {(isState('uploading') || isState('processing') || isState('processingError')) && (
          <Container maxWidth={'sm'}>
            <Box
              sx={(theme) => ({
                border: `1px solid ${theme.palette.grey[300]}`,
                borderRadius: 1,
                p: 8,
                height: 500,
              })}
            >
              {isState('uploading') && (
                <Stack spacing={2} height="100%">
                  <Typography variant="h3">Upload Financials</Typography>

                  <Stack spacing={2}>
                    <Typography color="textSecondary">
                      Upload a file containing company financial data, such as accountant prepared financial statement,
                      for one or more financial periods.
                    </Typography>

                    <Typography color="textSecondary">Supported file types: PDF, JPG, PNG</Typography>

                    <Typography color="textSecondary">Max file size: 20MB</Typography>
                  </Stack>

                  <UploadFiles
                    flexGrow={1}
                    onFileSelected={handleDocumentUpload}
                    accepts={['.png', '.jpeg', '.jpg', '.pdf']}
                  />
                </Stack>
              )}

              {isState('processing') && (
                <Stack spacing={2} justifyContent="center" alignItems="center" height="100%">
                  <Box height={64}>
                    <ContentLoader isLoading />
                  </Box>
                  <Stack alignItems="center">
                    <Typography variant="body2">Analysing financial data. This may take a moment.</Typography>
                    <Typography color="textSecondary">Please do not leave this page.</Typography>
                  </Stack>
                </Stack>
              )}

              {isState('processingError') && (
                <Stack spacing={2} justifyContent="center" alignItems="center" height="100%">
                  <Stack alignItems="center" spacing={2}>
                    <Typography color="error" align="center">
                      Failed to upload and process the document with the following error:
                    </Typography>
                    <Typography color="error">{getServerError(importError) || 'No error provided.'}</Typography>
                    <Button variant="contained" startIcon={<Refresh />} onClick={() => changeState('uploading')}>
                      Retry
                    </Button>
                  </Stack>
                </Stack>
              )}
            </Box>
          </Container>
        )}

        {isState('mapping') && (
          <Stack spacing={2}>
            <Alert severity="info" variant="outlined">
              Review the extracted financial data and the mapping to the financial scorecard for each financial period
              identified.
            </Alert>

            <Box sx={{ borderBottom: 1, borderColor: 'divider' }}>
              <Tabs value={selectedYear} onChange={(_, v: string) => setSelectedYear(v)}>
                {years.map((year) => (
                  <Tab key={year.year} label={year.year} value={year.year} />
                ))}
              </Tabs>
            </Box>

            <Stack direction="row" spacing={2} alignItems="flex-start">
              <Box sx={{ flex: 1, minWidth: 0, overflow: 'auto' }}>
                {selectedYearData && (
                  <FinancialScorecardMappingTable
                    year={selectedYearData}
                    onUpdateMapping={(id, scorecardCategory) => {
                      const path = findScorecardPathForValue(years, id);

                      if (path) setValue(path, scorecardCategory);
                    }}
                  />
                )}
              </Box>

              <Box sx={{ width: 400, minHeight: 100 }}>
                {fields.map(
                  (data, index) =>
                    data.year === selectedYear && (
                      <Fragment key={data.id}>
                        <FinancialScorecardImportYearForm
                          control={control}
                          setValue={setValue}
                          index={index}
                          scorecard={calculatedForYear}
                          isLoading={isAppliedScorecardFetching}
                        />
                      </Fragment>
                    )
                )}
              </Box>
            </Stack>
          </Stack>
        )}
      </PageContent>

      {isState('mapping') && (
        <PageActions
          primaryAction={{
            text: 'Import Data',
            onClick: handleApplyMappings,
            buttonProps: { loading: isEditCalculatorPending, disabled: isImportDisabled },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: handleNavigateBack,
          }}
        />
      )}
      <FormulaDrawer />
    </PageContainer>
  );
};

export default FinancialDocumentImport;
