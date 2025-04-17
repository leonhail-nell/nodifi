import Filter2Outlined from '@mui/icons-material/Filter2Outlined';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import WarningIcon from '@mui/icons-material/Warning';
import { Stack, TableCell, TableRow, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@nodifi/types';
import { useMemo } from 'react';
import { ColumnConfig, KeyOfAssetsAndLiabilitiesTableColumnConfig } from '../../../constants';
import { itemExists } from '../../../utils';

type AssetsAndLiabilitiesTableRowProps = {
  onClick?: (row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData) => void;
  row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData;
  columns: Record<KeyOfAssetsAndLiabilitiesTableColumnConfig, Omit<ColumnConfig, 'name'>>;
  showOwners?: boolean;
};

export const AssetsAndLiabilitiesTableRow = ({
  onClick,
  row,
  columns,
  showOwners,
}: AssetsAndLiabilitiesTableRowProps) => {
  const showSplitsRow = useMemo(() => row.splits.length > 0, [row.splits]);

  return (
    <>
      <TableRow
        sx={{
          paddingBottom: 0.5,
          ...(showSplitsRow && {
            '.MuiTableCell-root': {
              borderBottom: 'none',
            },
          }),
        }}
        onClick={() => onClick?.(row)}
      >
        <TableCell {...columns.Details}>
          {row.isUnmappedLiability ? (
            <Stack direction={'row'} alignItems={'center'} spacing={1}>
              <WarningIcon fontSize={'small'} color={'warning'} />
              <Typography variant={'body2'} color={'warning'} noWrap>
                Unmapped {t(`kinds:${row.kind}`)}
              </Typography>
            </Stack>
          ) : (
            <Stack>
              <Typography variant={'body2'} noWrap textTransform={'capitalize'}>
                {row.details1}
              </Typography>
              <Typography variant={'small'} noWrap textTransform={'capitalize'}>
                {row.details2}
              </Typography>
              <Typography variant={'small'} fontWeight={600} noWrap textTransform={'capitalize'}>
                {row.details3}
              </Typography>
            </Stack>
          )}
        </TableCell>
        {showOwners && (
          <TableCell {...columns.Owners}>
            <Stack>
              {row.owners.map((owner) => (
                <Typography key={owner.id} noWrap>
                  {owner.name}
                </Typography>
              ))}
            </Stack>
          </TableCell>
        )}
        <TableCell {...columns.AssetValue}>
          <Typography>
            {itemExists(
              [
                NodifiEnumKindsAsset.OwnerOccupied,
                NodifiEnumKindsAsset.InvestmentProperty,
                NodifiEnumKindsAsset.VehicleMotor,
                NodifiEnumKindsAsset.MotorVehicle,
                NodifiEnumKindsAsset.Boat,
                NodifiEnumKindsAsset.CamperTrailer,
                NodifiEnumKindsAsset.Caravan,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.MotorBike,
                NodifiEnumKindsAsset.OtherVehicle,
                NodifiEnumKindsAsset.Jetski,
                NodifiEnumKindsAsset.MotorHome,
                NodifiEnumKindsAsset.LightTrailer,
                NodifiEnumKindsAsset.HorseFloat,
                NodifiEnumKindsAsset.BusinessAccount,
                NodifiEnumKindsAsset.PersonalAccount,
                NodifiEnumKindsAsset.TermDeposit,
                NodifiEnumKindsAsset.ManagedFunds,
                NodifiEnumKindsAsset.Shares,
                NodifiEnumKindsAsset.BusinessEquity,
                NodifiEnumKindsAsset.GoodwillOfBusiness,
                NodifiEnumKindsAsset.Superannuation,
                NodifiEnumKindsAsset.Equipment,
                NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
                NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
                NodifiEnumKindsAsset.MedicalEquipment,
                NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
                NodifiEnumKindsAsset.ComputerHardware,
                NodifiEnumKindsAsset.POSSystems,
                NodifiEnumKindsAsset.SolarEquipment,
                NodifiEnumKindsAsset.OtherNotListed,
                NodifiEnumKindsAsset.Machinery,
                NodifiEnumKindsAsset.Stock,
                NodifiEnumKindsAsset.ToolsOfTrade,
                NodifiEnumKindsAsset.HomeContents,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.RigidTruck45t,
                NodifiEnumKindsAsset.TrailerTruck,
                NodifiEnumKindsAsset.Bus,
                NodifiEnumKindsAsset.Crane,
                NodifiEnumKindsAsset.AgriculturalMachinery,
                NodifiEnumKindsAsset.YellowGoods,
                NodifiEnumKindsAsset.CashInBank,
                NodifiEnumKindsAsset.PersonalAccount,
                NodifiEnumKindsAsset.TermDeposit,
                NodifiEnumKindsAsset.HomeContents,
                NodifiEnumKindsAsset.StockEquipment,
                NodifiEnumKindsAsset.ToolsOfTrade,
              ],
              row.kind || ''
            ) && row.assetValue.currency}
          </Typography>
        </TableCell>
        <TableCell {...columns.Borrowed}>
          <Typography>
            {itemExists(
              [
                NodifiEnumKindsAsset.OwnerOccupied,
                NodifiEnumKindsAsset.InvestmentProperty,
                NodifiEnumKindsAsset.VehicleMotor,
                NodifiEnumKindsAsset.MotorVehicle,
                NodifiEnumKindsAsset.Boat,
                NodifiEnumKindsAsset.CamperTrailer,
                NodifiEnumKindsAsset.Caravan,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.MotorBike,
                NodifiEnumKindsAsset.OtherVehicle,
                NodifiEnumKindsAsset.Jetski,
                NodifiEnumKindsAsset.MotorHome,
                NodifiEnumKindsAsset.LightTrailer,
                NodifiEnumKindsAsset.HorseFloat,
                NodifiEnumKindsAsset.Equipment,
                NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
                NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
                NodifiEnumKindsAsset.MedicalEquipment,
                NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
                NodifiEnumKindsAsset.ComputerHardware,
                NodifiEnumKindsAsset.POSSystems,
                NodifiEnumKindsAsset.SolarEquipment,
                NodifiEnumKindsAsset.OtherNotListed,
                NodifiEnumKindsLiability.CreditCard,
                NodifiEnumKindsLiability.FuelCard,
                NodifiEnumKindsLiability.LineOfCreditUnsecured,
                NodifiEnumKindsLiability.Overdraft,
                NodifiEnumKindsLiability.StoreCard,
                NodifiEnumKindsLiability.InterestFreeNoncard,
                NodifiEnumKindsLiability.LoanAsGuarantor,
                NodifiEnumKindsLiability.OtherLoan,
                NodifiEnumKindsLiability.PayDayLoan,
                NodifiEnumKindsLiability.UnsecuredPersonalLoan,
                NodifiEnumKindsLiability.OtherLiability,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.RigidTruck45t,
                NodifiEnumKindsAsset.TrailerTruck,
                NodifiEnumKindsAsset.Bus,
                NodifiEnumKindsAsset.Crane,
                NodifiEnumKindsAsset.AgriculturalMachinery,
                NodifiEnumKindsAsset.YellowGoods,
                NodifiEnumKindsLiability.NovatedLease,
                NodifiEnumKindsLiability.CarLoan,
                NodifiEnumKindsLiability.OtherAssetLoan,
                NodifiEnumKindsLiability.MortgageInvestment,
                NodifiEnumKindsLiability.MortgageOwnerOccupied,
                NodifiEnumKindsLiability.LineOfCreditSecured,
              ],
              row.kind || ''
            ) && row.borrowed.currency}
          </Typography>
        </TableCell>
        <TableCell {...columns.Owing}>
          <Typography>
            {itemExists(
              [
                NodifiEnumKindsAsset.OwnerOccupied,
                NodifiEnumKindsAsset.InvestmentProperty,
                NodifiEnumKindsAsset.VehicleMotor,
                NodifiEnumKindsAsset.MotorVehicle,
                NodifiEnumKindsAsset.Boat,
                NodifiEnumKindsAsset.CamperTrailer,
                NodifiEnumKindsAsset.Caravan,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.MotorBike,
                NodifiEnumKindsAsset.OtherVehicle,
                NodifiEnumKindsAsset.Jetski,
                NodifiEnumKindsAsset.MotorHome,
                NodifiEnumKindsAsset.LightTrailer,
                NodifiEnumKindsAsset.HorseFloat,
                NodifiEnumKindsAsset.Equipment,
                NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
                NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
                NodifiEnumKindsAsset.MedicalEquipment,
                NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
                NodifiEnumKindsAsset.ComputerHardware,
                NodifiEnumKindsAsset.POSSystems,
                NodifiEnumKindsAsset.SolarEquipment,
                NodifiEnumKindsAsset.OtherNotListed,
                NodifiEnumKindsAsset.Machinery,
                NodifiEnumKindsLiability.CreditCard,
                NodifiEnumKindsLiability.FuelCard,
                NodifiEnumKindsLiability.LineOfCreditUnsecured,
                NodifiEnumKindsLiability.Overdraft,
                NodifiEnumKindsLiability.StoreCard,
                NodifiEnumKindsLiability.InterestFreeNoncard,
                NodifiEnumKindsLiability.LoanAsGuarantor,
                NodifiEnumKindsLiability.OtherLoan,
                NodifiEnumKindsLiability.PayDayLoan,
                NodifiEnumKindsLiability.UnsecuredPersonalLoan,
                NodifiEnumKindsLiability.HECSHELP,
                NodifiEnumKindsLiability.OtherLiability,
                NodifiEnumKindsLiability.OutstandingTaxation,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.RigidTruck45t,
                NodifiEnumKindsAsset.TrailerTruck,
                NodifiEnumKindsAsset.Bus,
                NodifiEnumKindsAsset.Crane,
                NodifiEnumKindsAsset.AgriculturalMachinery,
                NodifiEnumKindsAsset.YellowGoods,
                NodifiEnumKindsLiability.NovatedLease,
                NodifiEnumKindsLiability.CarLoan,
                NodifiEnumKindsLiability.OtherAssetLoan,
                NodifiEnumKindsLiability.MortgageInvestment,
                NodifiEnumKindsLiability.MortgageOwnerOccupied,
                NodifiEnumKindsLiability.LineOfCreditSecured,
              ],
              row.kind || ''
            ) && row.owing.currency}
          </Typography>
        </TableCell>
        <TableCell {...columns.Expenses}>
          <Typography>
            {itemExists(
              [
                NodifiEnumKindsAsset.OwnerOccupied,
                NodifiEnumKindsAsset.InvestmentProperty,
                NodifiEnumKindsAsset.VehicleMotor,
                NodifiEnumKindsAsset.MotorVehicle,
                NodifiEnumKindsAsset.Boat,
                NodifiEnumKindsAsset.CamperTrailer,
                NodifiEnumKindsAsset.Caravan,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.MotorBike,
                NodifiEnumKindsAsset.OtherVehicle,
                NodifiEnumKindsAsset.Jetski,
                NodifiEnumKindsAsset.MotorHome,
                NodifiEnumKindsAsset.LightTrailer,
                NodifiEnumKindsAsset.HorseFloat,
                NodifiEnumKindsAsset.Equipment,
                NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
                NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
                NodifiEnumKindsAsset.MedicalEquipment,
                NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
                NodifiEnumKindsAsset.ComputerHardware,
                NodifiEnumKindsAsset.POSSystems,
                NodifiEnumKindsAsset.SolarEquipment,
                NodifiEnumKindsAsset.OtherNotListed,
                NodifiEnumKindsAsset.Machinery,
                NodifiEnumKindsLiability.CreditCard,
                NodifiEnumKindsLiability.FuelCard,
                NodifiEnumKindsLiability.LineOfCreditUnsecured,
                NodifiEnumKindsLiability.Overdraft,
                NodifiEnumKindsLiability.StoreCard,
                NodifiEnumKindsLiability.InterestFreeNoncard,
                NodifiEnumKindsLiability.LoanAsGuarantor,
                NodifiEnumKindsLiability.OtherLoan,
                NodifiEnumKindsLiability.PayDayLoan,
                NodifiEnumKindsLiability.UnsecuredPersonalLoan,
                NodifiEnumKindsLiability.HECSHELP,
                NodifiEnumKindsLiability.OtherLiability,
                NodifiEnumKindsLiability.OutstandingTaxation,
                NodifiEnumKindsAsset.PrimeMover,
                NodifiEnumKindsAsset.RigidTruck45t,
                NodifiEnumKindsAsset.TrailerTruck,
                NodifiEnumKindsAsset.Bus,
                NodifiEnumKindsAsset.Crane,
                NodifiEnumKindsAsset.AgriculturalMachinery,
                NodifiEnumKindsAsset.YellowGoods,
                NodifiEnumKindsLiability.NovatedLease,
                NodifiEnumKindsLiability.CarLoan,
                NodifiEnumKindsLiability.OtherAssetLoan,
                NodifiEnumKindsLiability.MortgageInvestment,
                NodifiEnumKindsLiability.MortgageOwnerOccupied,
                NodifiEnumKindsLiability.LineOfCreditSecured,
              ],
              row.kind || ''
            ) && row.monthlyExpense.currency}
          </Typography>
        </TableCell>
        <TableCell {...columns.Actions} size={'small'}>
          {row.toBePaidOut && (
            <Tooltip title={'To Be Paid Out'}>
              <MonetizationOnOutlined fontSize={'small'} color={'success'} />
            </Tooltip>
          )}
        </TableCell>
      </TableRow>

      {showSplitsRow && <SplitsRow row={row} columns={columns} />}
    </>
  );
};

type SplitsRowProps = {
  row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData;
  columns: Record<KeyOfAssetsAndLiabilitiesTableColumnConfig, Omit<ColumnConfig, 'name'>>;
};

export const SplitsRow = ({ row, columns }: SplitsRowProps) => {
  return (
    <TableRow
      sx={{
        paddingBottom: 0.5,
        '& .MuiTableCell-root': {
          paddingTop: '0px !important',
        },
      }}
    >
      <TableCell {...columns.Details}>
        <Stack direction={'row'} spacing={1} alignItems={'center'} flexWrap={'wrap'}>
          <Filter2Outlined fontSize={'small'} color={'info'} />

          <Typography color={'info.main'}>Splits</Typography>
        </Stack>
      </TableCell>
      <TableCell {...columns.Owners}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap color={'textSecondary'}>
              {split.lender}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.AssetValue}></TableCell>
      <TableCell {...columns.Borrowed}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap variant={'small'}>
              {split.borrowed.currency}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.Owing}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap variant={'small'}>
              {split.owing.currency}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.Expenses}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap variant={'small'}>
              {split.monthlyExpense.currency}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.Actions} size={'small'}></TableCell>
    </TableRow>
  );
};
