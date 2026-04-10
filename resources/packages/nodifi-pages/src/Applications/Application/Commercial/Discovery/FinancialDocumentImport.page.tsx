import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import Refresh from '@mui/icons-material/Refresh';
import { Alert, Box, Button, Container, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ActionButtons,
  ContentLoader,
  FormulaDrawer,
  Modal,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  UploadFiles,
  useImportFinancialScorecard,
  useModal,
  useStepper,
  useValidatedParams,
} from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';

const FinancialDocumentImport = () => {
  const { application, structure, node } = useValidatedParams(['application', 'structure', 'node']);
  const navigate = useNavigate();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const { mutate: importFinancialScorecard, error } = useImportFinancialScorecard();

  const [mappings, setMappings] =
    useState<App.Calculators.FinancialScorecards.Data.Responses.ImportFinancialScorecardResponseData>();

  const { goTo: changeState, isCurrent: isState } = useStepper({
    uploading: {},
    processing: {},
    processingError: {},
    mapping: {},
    mappingError: {},
  });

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
            setMappings(data);
            changeState('mapping');
          },
          onError: () => {
            changeState('processingError');
          },
        }
      );

      changeState('processing');
    },
    [application, changeState, importFinancialScorecard]
  );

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

            <Typography component="pre">{JSON.stringify(mappings, null, 2)}</Typography>
          </Stack>
        )}
      </PageContent>

      <FormulaDrawer />
    </PageContainer>
  );
};

export default FinancialDocumentImport;
