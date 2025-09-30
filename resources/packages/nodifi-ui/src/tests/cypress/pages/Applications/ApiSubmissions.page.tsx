import Sync from '@mui/icons-material/Sync';
import { Box, Chip, Stack, Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { NodifiEnumValuesLenderSubmissionStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { useParams } from 'react-router-dom';
import { Motion, PageLoader, StyledTableRow, SubmissionDetailsDrawer } from '../../../../components';
import { DateFormat, Modal } from '../../../../constants';
import { useGetLenderSubmissions, useModal } from '../../../../hooks';
import { LenderSubmissionDataWithResponseType } from '../../../../types';

export const ApiSubmissions = () => {
  const { application } = useParams();
  const { data: lenderSubmissions, isSuccess, isFetched } = useGetLenderSubmissions(application);
  const [open] = useModal(Modal.SubmissionDetailsDrawer);
  const [selectedSubmission, setSelectedSubmission] = useState<LenderSubmissionDataWithResponseType | null>(null);

  const handleClick = useCallback(
    (submission: LenderSubmissionDataWithResponseType) => {
      setSelectedSubmission(submission);
      open();
    },
    [open, setSelectedSubmission]
  );

  return (
    <Stack spacing={2} marginY={2} overflow={'auto'}>
      <TableContainer sx={{ minWidth: 900 }}>
        <Table stickyHeader>
          <TableHead>
            <StyledTableRow noCursor noHover>
              <TableCell>Lender</TableCell>
              <TableCell sx={{ whiteSpace: 'nowrap' }}>Submitted By</TableCell>
              <TableCell sx={{ whiteSpace: 'nowrap' }}>Lender Application ID</TableCell>
              <TableCell>Date</TableCell>
              <TableCell align="right" sx={{ whiteSpace: 'nowrap' }}>
                Submission Status
              </TableCell>
            </StyledTableRow>
          </TableHead>
          <TableBody>
            {isFetched ? (
              isSuccess && lenderSubmissions.length > 0 ? (
                lenderSubmissions.map((submission, index) => (
                  <StyledTableRow
                    key={submission.id}
                    noBorderBottom={index === lenderSubmissions.length - 1}
                    {...(submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched
                      ? { noHover: true, noCursor: true }
                      : { onClick: () => handleClick(submission) })}
                  >
                    <TableCell width={'25%'}>{submission.lender.name}</TableCell>
                    <TableCell width={'25%'}>{submission.submittedBy?.name ?? '-'}</TableCell>
                    <TableCell width={'15%'}>
                      {!!submission.externalReference ? submission.externalReference : '-'}
                    </TableCell>
                    <TableCell width={'25%'}>
                      <Typography variant="small" color="text.secondary">
                        {submission.createdAt && format(submission.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)}
                      </Typography>
                    </TableCell>
                    <TableCell align="right" width={'10%'}>
                      <Chip
                        icon={
                          submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched ? (
                            <Motion type="spin" animate={true}>
                              <Sync color="info" sx={{ display: 'block' }} />
                            </Motion>
                          ) : undefined
                        }
                        size="small"
                        variant={
                          submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
                            ? 'success'
                            : submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed
                              ? 'error'
                              : 'info'
                        }
                        label={submission.statusLabel}
                      />
                    </TableCell>
                  </StyledTableRow>
                ))
              ) : (
                <StyledTableRow noCursor noHover>
                  <TableCell colSpan={5}>No API submissions found.</TableCell>
                </StyledTableRow>
              )
            ) : (
              <StyledTableRow>
                <TableCell colSpan={12}>
                  <Box position={'relative'} height={44}>
                    <PageLoader isLoading />
                  </Box>
                </TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>

      <SubmissionDetailsDrawer submission={selectedSubmission} />
    </Stack>
  );
};
