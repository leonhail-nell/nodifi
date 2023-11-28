import { LenderResultsLogo } from '@/constants';
import { CheckCircle, Error, VerticalAlignBottom, VerticalAlignTop } from '@mui/icons-material';
import {
  Box,
  Button,
  FormControlLabel,
  Grid,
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

export const LenderResults = ({ lenders }: { lenders: App.Data.ServicingCalculator.LenderData[] }) => {
  type Surplus = {
    currency: string;
    value: number;
  };

  type Column = {
    id: 'lender' | 'serviceable' | 'surplus';
    label: string;
    minWidth?: number;
    align?: 'right';
    format?: (value: number | Surplus) => string;
  };

  const columns: readonly Column[] = [
    { id: 'lender', label: 'Lender' },
    {
      id: 'serviceable',
      label: 'Result',
    },
    {
      id: 'surplus',
      label: 'Surplus',
    },
  ];

  function getUrl(logo: string) {
    const filename = logo.replace('lender-logo-', '') as keyof typeof LenderResultsLogo;
    return LenderResultsLogo[filename];
  }

  const [ascending, setAscending] = useState(true);
  const [showPassOnly, setShowPassOnly] = useState(false);

  const parsedLenders = useMemo<App.Data.ServicingCalculator.LenderData[]>(() => {
    return orderBy(
      lenders.filter((item: App.Data.ServicingCalculator.LenderData) => (showPassOnly ? item.serviceable : true)),
      (item) => parseInt(get(item, 'surplus.value')),
      ascending ? 'asc' : 'desc'
    );
  }, [showPassOnly, ascending, lenders]);

  return (
    <>
      <Grid container marginBottom={2} justifyContent={'space-between'}>
        <Grid item>
          <Box>
            <Typography gutterBottom variant="h4" component="h4">
              Results
            </Typography>
          </Box>
          <Typography gutterBottom variant="body1" component="span">
            {lenders?.length || 0} Results
          </Typography>
        </Grid>
        <Grid item>
          <FormControlLabel
            sx={{ display: 'block' }}
            value="showPassOnly"
            control={
              <Switch
                id="showPassOnly"
                value={true}
                checked={showPassOnly}
                onChange={() => setShowPassOnly(!showPassOnly)}
              />
            }
            label="Show Pass Only"
            labelPlacement="start"
          />

          <Button
            startIcon={ascending ? <VerticalAlignBottom /> : <VerticalAlignTop />}
            onClick={() => setAscending(!ascending)}
          >
            Surplus {ascending ? 'Ascending' : 'Descending'}
          </Button>
        </Grid>
      </Grid>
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
    </>
  );
};
