import {
  AgriculturalMachineryInformation,
  HeavyVehicleInformation,
  LeisureGoodsInformation,
  Motion,
  MotorVehicleInformation,
  OtherEquipmentInformation,
  PageLoader,
  PageTitle,
  SecurityInformation,
  VendorDetailsInformation,
  YellowGoodsInformation,
} from '@/components';
import { useSecurities } from '@/hooks';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { Add, KeyboardArrowDown } from '@mui/icons-material';
import {
  Box,
  Collapse,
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
import { ReactElement, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const SecuritiesIndex = (props: { applicationGuid: string }) => {
  const navigate = useNavigate();
  const {
    data: securities,
    isLoading: isSecuritiesLoading,
    isSuccess: isSecuritiesSuccess,
    isError: isSecuritiesError,
  } = useSecurities(props.applicationGuid);

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Security',
        icon: Add,
        onClick: () => navigate('/securities/create'),
      },
    ];
  }, [navigate]);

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

  const CollapsibleRow = (props: { row: App.Data.Applications.PurchaseData }) => {
    const { row } = props;
    const [open, setOpen] = useState(false);

    return (
      <>
        <TableRow id={`security-${row.id}`} sx={{ '& > *': { borderBottom: 'unset' } }}>
          <TableCell scope="row">
            {`${row.condition} ${row.buildDate} ${row.make} ${row.model} ${row.variant}`}
          </TableCell>
          <TableCell align="right">{row.purchasePrice?.currency}</TableCell>
          <TableCell align="right">{row.requiredLoanAmount?.currency}</TableCell>
          <TableCell align="right" size={'small'} width={10}>
            <IconButton
              aria-label="expand row"
              size="small"
              sx={{ '&:hover': { backgroundColor: 'transparent' } }}
              onClick={() => setOpen(!open)}
              disableTouchRipple
            >
              <Motion key={row.id} type="rotate" animate={open}>
                <KeyboardArrowDown fontSize="small" />
              </Motion>
            </IconButton>
          </TableCell>
        </TableRow>
        <TableRow>
          <TableCell sx={{ paddingBottom: 0, paddingTop: 0 }} colSpan={4}>
            <Collapse in={open} timeout="auto" unmountOnExit>
              <Stack direction="column" spacing={2} sx={{ py: 2 }}>
                <SecurityInformation security={row} />
                <VendorDetailsInformation security={row} />
                <AdditionalInformation security={row} />
              </Stack>
            </Collapse>
          </TableCell>
        </TableRow>
      </>
    );
  };

  return (
    <Stack direction="column">
      <PageTitle title="Securities" actions={pageActions} />

      <TableContainer>
        <Table aria-label="collapsible table" id="securities-table">
          <TableHead>
            <TableRow>
              <TableCell>Description</TableCell>
              <TableCell align="right">Purchase Price</TableCell>
              <TableCell align="right">Loan Amount</TableCell>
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
              securities?.map((security) => <CollapsibleRow key={security.id} row={security} />)}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
