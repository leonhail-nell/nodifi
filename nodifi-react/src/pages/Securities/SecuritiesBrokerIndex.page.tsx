import {
  AgriculturalMachineryInformation,
  HeavyVehicleInformation,
  LeisureGoodsInformation,
  Motion,
  MotorVehicleInformation,
  OtherEquipmentInformation,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SecurityInformation,
  TableRowCollapse,
  VendorDetailsInformation,
  YellowGoodsInformation,
} from '@/components';
import { useSecurities } from '@/hooks';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { Add, KeyboardArrowDown } from '@mui/icons-material';
import {
  Box,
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
import { MouseEvent, ReactElement, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const SecuritiesBrokerIndex = () => {
  const { application } = useParams();
  const {
    data: securities,
    isLoading: isSecuritiesLoading,
    isSuccess: isSecuritiesSuccess,
    isError: isSecuritiesError,
  } = useSecurities(application || '');

  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Security',
        icon: Add,
        onClick: () => navigate(`/securities/${application}/create`),
      },
    ];
  }, [navigate, application]);

  const AdditionalInformation = (props: { security: App.Data.Applications.PurchaseData }) => {
    const { security } = props;

    if (security.kind?.id === NodifiEnumKindsPurchase.MotorVehicle) {
      security.parentKindId = NodifiEnumKindsPurchase.MotorVehicle;
    }

    const InformationComponents = new Map<string, ReactElement>([
      [NodifiEnumKindsPurchase.MotorVehicle, <MotorVehicleInformation security={security} />],
      [NodifiEnumKindsPurchase.HeavyVehicles, <HeavyVehicleInformation security={security} />],
      [NodifiEnumKindsPurchase.YellowGoods, <YellowGoodsInformation security={security} />],
      [NodifiEnumKindsPurchase.AgriculturalMachinery, <AgriculturalMachineryInformation security={security} />],
      [NodifiEnumKindsPurchase.OtherEquipment, <OtherEquipmentInformation security={security} />],
      [NodifiEnumKindsPurchase.LeisureGoods, <LeisureGoodsInformation security={security} />],
    ]);

    return (
      InformationComponents.get(security.parentKindId) && (
        <Stack direction={'column'}>
          <Box mb={1}>
            <Typography variant="body2">Additional Information</Typography>
          </Box>
          {InformationComponents.get(security.parentKindId) || null}
        </Stack>
      )
    );
  };

  const SecuritiesRow = (props: { row: App.Data.Applications.PurchaseData }) => {
    const { row } = props;
    const [open, setOpen] = useState(false);

    const handleClickOpen = (e: MouseEvent) => {
      e.stopPropagation();
      setOpen(!open);
    };

    return (
      <>
        <TableRow id={`security-${row.id}`} onClick={() => navigate(`/securities/${application}/${row.id}`)}>
          <TableCell scope="row">
            <Typography variant="body1">
              {`${row.condition} ${row.buildDate} ${row.make} ${row.model} ${row.variant}`}
            </Typography>
          </TableCell>
          <TableCell align="right">{row.purchasePrice?.currency}</TableCell>
          <TableCell align="right">{row.requiredLoanAmount?.currency}</TableCell>
          <TableCell align="right" size={'small'} width={10} onClick={(e: MouseEvent) => handleClickOpen(e)}>
            <IconButton aria-label="expand row" size="small" disableTouchRipple>
              <Motion key={row.id} type="rotate" animate={open}>
                <KeyboardArrowDown fontSize="small" />
              </Motion>
            </IconButton>
          </TableCell>
        </TableRow>
        <TableRowCollapse
          open={open}
          tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
          tableCellProps={{ colSpan: 4 }}
        >
          <Stack direction="column" spacing={2} sx={{ py: 2 }}>
            <SecurityInformation security={row} />
            <VendorDetailsInformation security={row} />
            <AdditionalInformation security={row} />
          </Stack>
        </TableRowCollapse>
      </>
    );
  };

  return (
    <PageContainer size="lg">
      <PageHeader>
        <PageTitle title="Securities" actions={pageActions} />
      </PageHeader>

      <PageContent>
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
              {isSecuritiesLoading && <PageLoader isLoading={true} />}

              {isSecuritiesError && (
                <TableRow>
                  <TableCell scope="row" colSpan={4} align="center">
                    <Typography variant={'body1'}>Unable to fetch securities for this application</Typography>
                  </TableCell>
                </TableRow>
              )}

              {isSecuritiesSuccess && !securities?.length && (
                <TableRow>
                  <TableCell scope="row" colSpan={4} align="center">
                    <Typography variant={'body1'}>No securities found</Typography>
                  </TableCell>
                </TableRow>
              )}

              {isSecuritiesSuccess &&
                securities?.length &&
                securities?.map((security) => <SecuritiesRow key={security.id} row={security} />)}
            </TableBody>
          </Table>
        </TableContainer>
      </PageContent>
    </PageContainer>
  );
};
