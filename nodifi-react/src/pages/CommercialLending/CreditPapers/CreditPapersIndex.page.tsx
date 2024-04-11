import { ActionsMenu, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import {
  Add,
  ContentCopyOutlined,
  DeleteOutlined,
  DownloadOutlined,
  EditOutlined,
  VisibilityOutlined,
} from '@mui/icons-material';
import {
  Chip,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { ReactElement, useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

export const CreditPapersIndex = (): ReactElement => {
  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Credit Paper',
        onClick: () => {
          navigate(`./create`);
        },
        icon: Add,
      },
    ];
  }, [navigate]);

  const creditPapers = [
    {
      id: '1',
      name: 'Paper for submission to westpac',
      modified: 'Bob Jones 01/01/2023 at 10:31am',
      status: 'complete',
    },
    {
      id: '2',
      name: 'Exploration credit paper',
      modified: 'Bob Jones 01/01/2023 at 10:31am',
      status: 'draft',
    },
  ];

  const handleClickRow = (creditPaper: string, status: string) => {
    if (status === 'draft') {
      return navigate(`./${creditPaper}/edit`);
    }

    navigate(`./${creditPaper}`);
  };

  const handleDuplicateCreditPaper = useCallback(
    (creditPaper: string) => {
      navigate(`./${creditPaper}/duplicate`);
    },
    [navigate]
  );

  const handleDeleteCreditPaper = useCallback(
    (creditPaper: string) => {
      navigate(`./${creditPaper}`);
    },
    [navigate]
  );

  const referenceActions = useCallback(
    (creditPaper: string) => {
      return [
        {
          icon: VisibilityOutlined,
          title: 'View',
          onClick: () => navigate(`./${creditPaper}`),
        },
        {
          icon: ContentCopyOutlined,
          title: 'Duplicate',
          onClick: () => handleDuplicateCreditPaper(creditPaper),
        },
        {
          icon: DownloadOutlined,
          title: 'Download',
          onClick: () => navigate(`./${creditPaper}`),
        },
        {
          icon: DeleteOutlined,
          title: 'Delete',
          onClick: () => handleDeleteCreditPaper(creditPaper),
        },
      ];
    },
    [handleDeleteCreditPaper, handleDuplicateCreditPaper, navigate]
  );

  const referenceActionsDraft = useCallback(
    (creditPaper: string) => {
      return [
        {
          icon: EditOutlined,
          title: 'Edit',
          onClick: () => navigate(`./${creditPaper}`),
        },
        {
          icon: ContentCopyOutlined,
          title: 'Duplicate',
          onClick: () => handleDuplicateCreditPaper(creditPaper),
        },
        {
          icon: DeleteOutlined,
          title: 'Delete',
          onClick: () => handleDeleteCreditPaper(creditPaper),
        },
      ];
    },
    [handleDeleteCreditPaper, handleDuplicateCreditPaper, navigate]
  );

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Credit Papers'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <TableContainer>
          <Table id="scenarios">
            <TableHead>
              <TableRow>
                <TableCell>Name</TableCell>
                <TableCell width={300}>Last Modified</TableCell>
                <TableCell width={60}></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {creditPapers.map((creditPaper) => (
                <TableRow
                  key={creditPaper.id}
                  onClick={() => handleClickRow(creditPaper.id, creditPaper.status)}
                  sx={{
                    '&:last-child': {
                      '& .MuiTableCell-root': {
                        borderBottom: 'none',
                      },
                    },
                  }}
                >
                  <TableCell>
                    <Stack direction="row" spacing={1}>
                      <Typography>{creditPaper.name}</Typography>

                      {creditPaper.status === 'draft' && (
                        <Chip size="small" variant="light" color="info" label="Draft" />
                      )}
                    </Stack>
                  </TableCell>
                  <TableCell>
                    <Typography>{creditPaper.modified}</Typography>
                  </TableCell>
                  <TableCell size={'small'}>
                    <ActionsMenu
                      actions={
                        creditPaper.status === 'draft'
                          ? referenceActionsDraft(creditPaper.id)
                          : referenceActions(creditPaper.id)
                      }
                    />
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </PageContent>

      <PageActions
        tertiaryAction={{
          text: 'Back',
          buttonProps: {
            variant: 'light',
          },
          onClick: () => navigate('../scenarios'),
        }}
      />
    </PageContainer>
  );
};
