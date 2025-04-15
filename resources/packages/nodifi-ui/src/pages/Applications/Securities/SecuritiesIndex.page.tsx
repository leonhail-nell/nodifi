import Add from '@mui/icons-material/Add';
import KeyboardArrowDown from '@mui/icons-material/KeyboardArrowDown';
import {
  Button,
  IconButton,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { MouseEvent, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  Motion,
  PageContainer,
  PageContent,
  PageLoader,
  SecurityTableRowCollapse,
  StyledTableRow,
  TableRowCollapse,
} from '../../../components';
import { PurchasesSummary } from '../../../components/Blocks/Securities/PurchasesSummary.component';
import { useApplication, useGetLoanSpecificDetails, useGetSecurities } from '../../../hooks';
import { booleanToYesNoString } from '../../../utils';

const SecuritiesRow = (props: {
  row: App.Enablement.Data.Responses.SecurityIndexData;
  navigationDisabled: boolean;
  lastRow: boolean;
}) => {
  const navigate = useNavigate();
  const { row, navigationDisabled, lastRow } = props;
  const [open, setOpen] = useState(false);

  const handleClickOpen = (e: MouseEvent) => {
    e.stopPropagation();
    setOpen(!open);
  };

  const handleTableRowClick = () => {
    if (navigationDisabled) {
      return;
    }

    navigate(`${row.id}`);
  };

  return (
    <>
      <StyledTableRow id={`security-${row.id}`} onClick={handleTableRowClick} noBorderBottom={lastRow}>
        <TableCell scope="row">
          <Typography variant="body1">{row.displayName}</Typography>
        </TableCell>
        <TableCell align="right">{row.purchasePrice?.currency}</TableCell>
        <TableCell align="right">{row.loanAmount?.currency}</TableCell>
        <TableCell align="right" size={'small'} width={10} onClick={(e: MouseEvent) => handleClickOpen(e)}>
          <IconButton aria-label="expand row" size="small" disableTouchRipple>
            <Motion key={row.id} type="rotate" animate={open}>
              <KeyboardArrowDown fontSize="small" />
            </Motion>
          </IconButton>
        </TableCell>
      </StyledTableRow>
      <TableRowCollapse
        open={open}
        tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
        tableCellProps={{ colSpan: 4 }}
      >
        <SecurityTableRowCollapse security={row} />
      </TableRowCollapse>
    </>
  );
};

export const SecuritiesIndex = () => {
  const { application } = useParams();
  const {
    data: purchases,
    isLoading: isPurchasesLoading,
    isSuccess: isPurchasesSuccess,
    isError: isPurchasesError,
  } = useGetSecurities(application);
  const { data: applicationData } = useApplication(application);
  const { data: loanData } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const navigate = useNavigate();

  const showPolicies = useMemo(() => {
    if (!loanData?.productType) return true;

    const allowedProductTypes: TypeOfEnumsApplicationsProductType[] = [
      EnumsApplicationsProductType.ChattelMortgageSSA,
      EnumsApplicationsProductType.ConsumerLoan,
      EnumsApplicationsProductType.LeaseNovatedLease,
      EnumsApplicationsProductType.RentalOperatingLease,
    ];

    return allowedProductTypes.includes(loanData.productType);
  }, [loanData]);

  const handlePolicyRowClick = useCallback(
    (id: string) => {
      if (applicationData?.applicationUserContext?.isEditApplicationDisabled) {
        return;
      }

      navigate(`policy/${id}`);
    },
    [navigate, applicationData]
  );

  return (
    <PageContainer sx={{ my: 2 }}>
      <PageContent spacing={2}>
        {purchases && <PurchasesSummary summary={purchases.summary} />}

        <Stack direction={'row'} justifyContent={'space-between'}>
          <Stack>
            <Typography variant={'h3'}>Assets</Typography>
            <Typography>Physical items being funded as part of this transaction.</Typography>
          </Stack>
          <Button
            sx={{ marginBottom: 1 }}
            variant={'contained'}
            color={'primary'}
            startIcon={<Add />}
            onClick={() => navigate('./create')}
            disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
          >
            Asset
          </Button>
        </Stack>

        <TableContainer>
          <Table aria-label="collapsible table" id="securities-table">
            <TableHead>
              <TableRow>
                <TableCell>Description</TableCell>
                <TableCell align="right" width={180}>
                  Purchase Price
                </TableCell>
                <TableCell align="right" width={180}>
                  Loan Amount
                </TableCell>
                <TableCell />
              </TableRow>
            </TableHead>
            <TableBody>
              {isPurchasesLoading && (
                <StyledTableRow noBorderBottom>
                  <TableCell colSpan={5} align="center">
                    <PageLoader isLoading={true} />
                  </TableCell>
                </StyledTableRow>
              )}

              {isPurchasesError && (
                <StyledTableRow noBorderBottom>
                  <TableCell colSpan={4} align="center">
                    <Typography variant={'body1'}>Unable to fetch assets for this application</Typography>
                  </TableCell>
                </StyledTableRow>
              )}

              {isPurchasesSuccess && purchases.assets.length === 0 && (
                <StyledTableRow noBorderBottom>
                  <TableCell colSpan={4} align="center">
                    <Typography variant={'body1'}>No assets found</Typography>
                  </TableCell>
                </StyledTableRow>
              )}

              {isPurchasesSuccess &&
                purchases?.assets.length > 0 &&
                purchases.assets.map((asset, index) => (
                  <SecuritiesRow
                    key={asset.id}
                    row={asset}
                    navigationDisabled={!!applicationData?.applicationUserContext?.isEditApplicationDisabled}
                    lastRow={index === purchases.assets.length - 1}
                  />
                ))}
            </TableBody>
          </Table>
        </TableContainer>

        {showPolicies && (
          <Stack direction={'row'} justifyContent={'space-between'}>
            <Stack>
              <Typography variant={'h3'}>Policies</Typography>
              <Typography>
                Add additional purchases for warranties and insurance premiums being sold as part of this transaction.
              </Typography>
            </Stack>
            <Button
              sx={{ marginBottom: 1 }}
              variant={'contained'}
              color={'primary'}
              startIcon={<Add />}
              onClick={() => navigate('./policy/create')}
              disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
            >
              Policy
            </Button>
          </Stack>
        )}

        {showPolicies && (
          <TableContainer>
            <Table id="policies-table">
              <TableHead>
                <TableRow>
                  <TableCell width={180}>Type</TableCell>
                  <TableCell width={800}>Description</TableCell>
                  <TableCell width={180}>Provider</TableCell>
                  <TableCell width={180}>Financed</TableCell>
                  <TableCell align="right" width={180}>
                    Premium
                  </TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                {isPurchasesLoading && (
                  <StyledTableRow noBorderBottom>
                    <TableCell colSpan={5} align="center">
                      <PageLoader isLoading={true} />
                    </TableCell>
                  </StyledTableRow>
                )}

                {isPurchasesError && (
                  <StyledTableRow noBorderBottom>
                    <TableCell colSpan={4} align="center">
                      <Typography variant={'body1'}>Unable to fetch policies for this application</Typography>
                    </TableCell>
                  </StyledTableRow>
                )}

                {isPurchasesSuccess && purchases.policies.length === 0 && (
                  <StyledTableRow noBorderBottom>
                    <TableCell colSpan={5} align="center">
                      <Typography variant={'body1'}>No policies found</Typography>
                    </TableCell>
                  </StyledTableRow>
                )}

                {isPurchasesSuccess &&
                  purchases?.policies.length > 0 &&
                  purchases.policies.map((policy, index) => (
                    <StyledTableRow
                      key={policy.id}
                      onClick={() => handlePolicyRowClick(policy.id)}
                      noBorderBottom={index === purchases.policies.length - 1}
                    >
                      <TableCell>{policy.type?.name}</TableCell>
                      <TableCell>
                        <Typography
                          noWrap
                          sx={{
                            overflow: 'hidden',
                            textOverflow: 'ellipsis',
                            whiteSpace: 'nowrap',
                            display: 'block',
                            maxWidth: 800,
                          }}
                        >
                          {policy.description}
                        </Typography>
                      </TableCell>
                      <TableCell>{policy.provider}</TableCell>
                      <TableCell>{booleanToYesNoString(policy.isFinanced)}</TableCell>
                      <TableCell align={'right'}>{policy?.premium?.currency}</TableCell>
                    </StyledTableRow>
                  ))}
              </TableBody>
            </Table>
          </TableContainer>
        )}
      </PageContent>
    </PageContainer>
  );
};
