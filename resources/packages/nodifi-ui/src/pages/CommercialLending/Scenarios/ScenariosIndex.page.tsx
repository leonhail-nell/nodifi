import Add from '@mui/icons-material/Add';
import ContentCopyOutlined from '@mui/icons-material/ContentCopyOutlined';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import EditOutlined from '@mui/icons-material/EditOutlined';
import {
  Chip,
  CircularProgress,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
  Typography,
} from '@mui/material';
import { ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  ActionsMenu,
  DeleteDialog,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledTableRow,
} from '../../../components';
import { useCreateScenario, useDeleteScenario, useDuplicateScenario, usePaginatedScenarios } from '../../../hooks';
import { useNotifications } from '../../../providers';

export const ScenariosIndex = (): ReactElement => {
  const { application } = useParams();
  const [page, setPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(25);
  const {
    isLoading,
    data: scenarios,
    total,
    perPage,
    hasNextPage,
    hasPreviousPage,
  } = usePaginatedScenarios(page, rowsPerPage, application, { useErrorBoundary: true });
  const { mutate: createScenario } = useCreateScenario();
  const { mutate: deleteScenario } = useDeleteScenario();
  const { mutate: duplicateScenario } = useDuplicateScenario();
  const [open, setOpen] = useState(false);
  const [selectedScenario, setSelectedScenario] =
    useState<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioRowData>();
  const notification = useNotifications();
  const navigate = useNavigate();

  const handleCreateScenario = useCallback(() => {
    createScenario(
      { application },
      {
        onSuccess: (scenario) => {
          navigate(`./${scenario.id}`);
        },
        onError: () =>
          notification.addNotification({
            title: 'Failed to create scenario',
            severity: 'error',
          }),
      }
    );
  }, [application, createScenario, navigate, notification]);

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Scenario',
        icon: Add,
        onClick: handleCreateScenario,
      },
    ];
  }, [handleCreateScenario]);

  const handleClickRow = (scenario: string) => {
    navigate(`./${scenario}`);
  };

  const handleSuccessfulDelete = useCallback(() => {
    setSelectedScenario(undefined);
    setOpen(false);
  }, []);

  const handleDuplicateScenario = useCallback(
    (scenario: string) => {
      duplicateScenario(
        { application, scenario },
        {
          onError: () =>
            notification.addNotification({
              title: 'Failed to duplicate scenario',
              severity: 'error',
            }),
        }
      );
    },
    [application, duplicateScenario, notification]
  );

  const handleDeleteScenario = useCallback(
    (scenario?: string) => {
      deleteScenario(
        { application, scenario },
        {
          onSuccess: handleSuccessfulDelete,
          onError: () => {
            notification.addNotification({
              title: 'Failed to delete scenario',
              severity: 'error',
            });
            setOpen(false);
          },
        }
      );
    },
    [application, deleteScenario, handleSuccessfulDelete, notification]
  );

  const referenceActions = useCallback(
    (scenario: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioRowData) => {
      return [
        {
          icon: EditOutlined,
          title: 'Edit',
          onClick: () => navigate(`./${scenario.id}`),
        },
        {
          icon: ContentCopyOutlined,
          title: 'Duplicate',
          onClick: () => handleDuplicateScenario(scenario.id),
        },
        {
          icon: DeleteOutlined,
          title: 'Delete',
          onClick: () => {
            setSelectedScenario(scenario);
            setOpen(true);
          },
        },
      ];
    },
    [handleDuplicateScenario, navigate]
  );

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Scenarios'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <TableContainer>
          <Table id="scenarios">
            <TableHead>
              <TableRow>
                <TableCell>Name</TableCell>
                <TableCell width={60}></TableCell>
                <TableCell width={200} align="right">
                  Proposed Amount
                </TableCell>
                <TableCell width={60}></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {scenarios?.data?.length ? (
                scenarios?.data?.map((scenario) => (
                  <TableRow
                    key={scenario.id}
                    onClick={() => handleClickRow(scenario.id)}
                    sx={{
                      '&:last-child': {
                        '& .MuiTableCell-root': {
                          borderBottom: 'none',
                        },
                      },
                    }}
                  >
                    <TableCell>
                      <Stack maxWidth={400}>
                        <Typography>{scenario.name}</Typography>
                        <Typography variant="small" noWrap>
                          {scenario.description.replace(/(<([^>]+)>)/gi, ' ')}
                        </Typography>
                      </Stack>
                    </TableCell>
                    <TableCell>
                      {scenario.isPrimary && (
                        <Chip
                          size="small"
                          sx={(theme) => ({
                            backgroundColor: theme.palette.primary.lighter,
                            color: theme.palette.primary.main,
                          })}
                          label={'Primary'}
                        />
                      )}
                    </TableCell>
                    <TableCell align="right">{scenario.proposedLending.currency}</TableCell>
                    <TableCell size={'small'}>
                      <ActionsMenu actions={referenceActions(scenario)} />
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <StyledTableRow>
                  <TableCell colSpan={3}>
                    {isLoading ? (
                      <CircularProgress size={32} sx={{ position: 'sticky', top: '50%', left: '50%' }} />
                    ) : (
                      <Typography>No scenarios found.</Typography>
                    )}
                  </TableCell>
                </StyledTableRow>
              )}
            </TableBody>
          </Table>
          <TablePagination
            count={total}
            page={page - 1}
            component={'div'}
            onPageChange={(_, page: number) => setPage(page + 1)}
            onRowsPerPageChange={(event) => setRowsPerPage(Number(event.target.value))}
            rowsPerPage={perPage}
            showFirstButton
            showLastButton
            slotProps={{
              actions: {
                nextButton: {
                  disabled: !hasNextPage,
                },
                previousButton: {
                  disabled: !hasPreviousPage,
                },
              },
            }}
          />
        </TableContainer>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../credit-papers'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../feasibility'),
        }}
      />

      <DeleteDialog
        onDelete={() => handleDeleteScenario(selectedScenario?.id)}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Scenario?'}
        description={`Are you sure you want to delete ${
          selectedScenario?.name || 'this Scenario'
        } from the application?`}
      />
    </PageContainer>
  );
};
