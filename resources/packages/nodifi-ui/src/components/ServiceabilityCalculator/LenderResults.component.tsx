import CheckCircle from '@mui/icons-material/CheckCircle';
import Error from '@mui/icons-material/Error';
import {
  FormControlLabel,
  Grid,
  Stack,
  Switch,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { get, orderBy } from 'lodash';
import { useMemo, useState } from 'react';
import { LenderResultsLogo } from '../../constants';

export const LenderResults = ({ lenders }: { lenders: App.Data.ServicingCalculator.LenderData[] }) => {
  type Surplus = {
    currency: string;
    value: number;
  };

  type Column = {
    id: 'lender' | 'serviceable' | 'surplus';
    label: string;
    minWidth?: number;
    align?: 'right' | 'left';
    format?: (value: number | Surplus) => string;
  };

  const columns: readonly Column[] = [
    { id: 'lender', label: 'Lender', align: 'left' },
    {
      id: 'serviceable',
      label: 'Result',
      align: 'left',
    },
    {
      id: 'surplus',
      label: 'Surplus',
      align: 'right',
    },
  ];

  function getUrl(logo: string) {
    const filename = logo.replace('lender-logo-', '') as keyof typeof LenderResultsLogo;
    return LenderResultsLogo[filename];
  }

  const [showPassOnly, setShowPassOnly] = useState(false);

  const parsedLenders = useMemo<App.Data.ServicingCalculator.LenderData[]>(() => {
    return orderBy(
      lenders.filter((item: App.Data.ServicingCalculator.LenderData) => (showPassOnly ? item.serviceable : true)),
      (item) => parseInt(get(item, 'surplus.value'))
    );
  }, [showPassOnly, lenders]);

  return (
    <Stack direction="column" spacing={1}>
      <Stack direction="column" justifyContent="space-between" alignItems="start" spacing={1}>
        <Typography gutterBottom variant="h4">
          Results
        </Typography>

        <Stack direction="row" spacing={1} justifyContent="space-between" alignItems="center" alignSelf="stretch">
          <Typography gutterBottom variant="small">
            {lenders?.length || 0} Results
          </Typography>

          <FormControlLabel
            value="showPassedOnly"
            control={
              <Switch
                id="showPassedOnly"
                value={true}
                checked={showPassOnly}
                onChange={() => setShowPassOnly(!showPassOnly)}
              />
            }
            label={
              <Stack direction="row">
                <Typography variant="body1">
                  Show{' '}
                  <Typography color="primary" component="span">
                    Passed
                  </Typography>{' '}
                  Only
                </Typography>
              </Stack>
            }
            labelPlacement="start"
            sx={{ flexDriection: 'row-reverse' }}
          />
        </Stack>
      </Stack>

      <TableContainer>
        <Table stickyHeader aria-label="sticky table">
          <TableHead>
            <TableRow>
              {columns.map((column) => (
                <TableCell key={column.id} align={column.align} style={{ minWidth: column.minWidth }}>
                  {column.label}
                </TableCell>
              ))}
            </TableRow>
          </TableHead>
          <TableBody>
            {parsedLenders &&
              parsedLenders.map((row, index) => {
                return (
                  <TableRow hover role="checkbox" tabIndex={-1} key={`${row.lender}-${index}`}>
                    <TableCell key={'lender'}>
                      <img width={80} src={getUrl(row.logo)} alt={row.lender} />
                    </TableCell>
                    <TableCell key={'serviceable'}>
                      <Grid container alignItems={'center'} gap={1}>
                        {row.serviceable ? <CheckCircle color={'success'} /> : <Error color={'warning'} />}
                        <Typography color={row.serviceable ? 'green' : 'orange'} variant="body1" component="span">
                          {row.serviceable ? 'Passed' : 'Warning'}
                        </Typography>
                      </Grid>
                    </TableCell>
                    <TableCell align={'right'} key={'surplus'}>
                      {row.surplus.currency}
                    </TableCell>
                  </TableRow>
                );
              })}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
