import { zodResolver } from '@hookform/resolvers/zod';
import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import Refresh from '@mui/icons-material/Refresh';
import { Alert, Box, Button, Container, Stack, Tab, Tabs, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ActionButtons,
  ContentLoader,
  financialDocumentImportFormSchema,
  FinancialDocumentImportFormSchemaType,
  FinancialScorecardMappingTable,
  FormulaDrawer,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  UploadFiles,
  useImportFinancialScorecard,
  useModal,
  useNode,
  useStepper,
  useValidatedParams,
} from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { findScorecardPathForValue } from './financialDocumentImport';

const FinancialDocumentImport = () => {
  const { application, structure, node } = useValidatedParams(['application', 'structure', 'node']);
  const navigate = useNavigate();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const { data: nodeData, isSuccess: isNodeSuccess } = useNode(application, node, { throwOnError: true });
  const { mutate: importFinancialScorecard, error } = useImportFinancialScorecard();
  const { goTo: changeState, isCurrent: isState } = useStepper({
    uploading: {},
    processing: {},
    processingError: {},
    mapping: {},
    mappingError: {},
  });

  const { setValue, getValues, watch } = useForm<FinancialDocumentImportFormSchemaType>({
    resolver: zodResolver(financialDocumentImportFormSchema),
    defaultValues: {
      years: [],
    },
  });

  const years = watch('years');

  const [selectedYear, setSelectedYear] = useState<string>('');
  const selectedYearData = useMemo(() => years?.find((y) => y.year === selectedYear) ?? '', [selectedYear, years]);

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        startIcon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);

  const handleDocumentUpload = useCallback(
    (file: File) => {
      importFinancialScorecard(
        { application, file },
        {
          onSuccess: (data) => {
            setValue('years', data.years);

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

  const handleApplyMappings = useCallback(() => {
    if (!nodeData) {
      throw new Error('Node does not exist.');
    }

    // TODO: Save the mapped calculator input.
    console.log(getValues());
  }, [nodeData, getValues]);

  if (!isNodeSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label={'Application'}
              onClick={() =>
                navigate(
                  paths.applications.application.commercial.discovery.roleTree.structure.node.financialData.href(
                    application,
                    structure,
                    node
                  )
                )
              }
            />
          }
          title="Import Financial Data"
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>

      <PageContent>
        {isState('uploading') && (
          <Container maxWidth={'sm'}>
            <Box
              sx={(theme) => ({
                border: `1px solid ${theme.palette.grey[300]}`,
                borderRadius: 1,
                p: 8,
                height: 500,
              })}
            >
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
            </Box>
          </Container>
        )}

        {isState('processing') && (
          <Container maxWidth={'sm'}>
            <Box
              sx={(theme) => ({
                border: `1px solid ${theme.palette.grey[300]}`,
                borderRadius: 1,
                p: 8,
                height: 500,
              })}
            >
              <Stack spacing={2} justifyContent="center" alignItems="center" height="100%">
                <Box height={64}>
                  <ContentLoader isLoading />
                </Box>
                <Stack alignItems="center">
                  <Typography variant="body2">Analysing financial data. This may take a moment.</Typography>
                  <Typography color="textSecondary">Please do not leave this page.</Typography>
                </Stack>
              </Stack>
            </Box>
          </Container>
        )}

        {isState('processingError') && (
          <Container maxWidth={'sm'}>
            <Box
              sx={(theme) => ({
                border: `1px solid ${theme.palette.grey[300]}`,
                borderRadius: 1,
                p: 8,
                height: 500,
              })}
            >
              <Stack spacing={2} justifyContent="center" alignItems="center" height="100%">
                <Stack alignItems="center" spacing={2}>
                  <Typography color="error" align="center">
                    Failed to upload and process the document with the following error:
                  </Typography>
                  <Typography color="error">{getServerError(error) || 'No error provided.'}</Typography>
                  <Button variant="contained" startIcon={<Refresh />} onClick={() => changeState('uploading')}>
                    Retry
                  </Button>
                </Stack>
              </Stack>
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

                      if (path) setValue(path, scorecardCategory ? [scorecardCategory] : []);
                    }}
                  />
                )}
              </Box>
            </Stack>
          </Stack>
        )}
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Import Data',
          onClick: handleApplyMappings,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(
              paths.applications.application.commercial.discovery.roleTree.structure.node.financialData.href(
                application,
                structure,
                node
              )
            ),
        }}
      />
      <FormulaDrawer />
    </PageContainer>
  );
};

export default FinancialDocumentImport;
