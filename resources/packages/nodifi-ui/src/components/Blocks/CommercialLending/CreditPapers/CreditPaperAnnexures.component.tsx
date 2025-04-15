import {
  Divider,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { grey } from '@mui/material/colors';
import { format } from 'date-fns';
import { Fragment } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { DateFormat } from '../../../../constants';
import { CreditPaperWizardSchemaType } from '../../../../schemas';
import { CheckboxField } from '../../../Forms/CheckboxField.component';

export const CreditPaperAnnexures = () => {
  const { control } = useFormContext<CreditPaperWizardSchemaType>();

  const { fields: peopleFields } = useFieldArray({
    control,
    name: 'annexures.peopleDetails',
  });

  const { fields: businessFeasibilitiesFields } = useFieldArray({
    control,
    name: 'annexures.businessFeasibilities',
  });

  const { fields: personFeasibilitiesFields } = useFieldArray({
    control,
    name: 'annexures.personFeasibilities',
  });

  return (
    <Stack spacing={2}>
      <Typography variant={'h5'}>Feasibility</Typography>

      <Typography variant={'h4'}>Businesses</Typography>

      <TableContainer>
        <Table id="feasibility-businesses-table">
          <TableHead>
            <TableRow>
              <TableCell>Tool</TableCell>
              <TableCell>Description</TableCell>
              <TableCell width={150}>Date Created</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {businessFeasibilitiesFields.map((business, businessIndex) => (
              <Fragment key={business.id}>
                <TableRow key={business.id}>
                  <TableCell colSpan={3}>
                    <Typography variant={'body2'}>{business.name}</Typography>
                  </TableCell>
                </TableRow>
                {business.calculators.map((calculator, calculatorIndex) => (
                  <TableRow key={calculator.id}>
                    <TableCell>
                      <CheckboxField
                        control={control}
                        name={`annexures.businessFeasibilities.${businessIndex}.calculators.${calculatorIndex}.enabled`}
                      />
                      {calculator.name}
                    </TableCell>
                    <TableCell>{calculator.description}</TableCell>
                    <TableCell>{format(calculator.createdAt, DateFormat.DAY_MONTH_YEAR)}</TableCell>
                  </TableRow>
                ))}
              </Fragment>
            ))}
          </TableBody>
        </Table>
      </TableContainer>

      <Typography variant={'h4'}>People</Typography>

      <TableContainer>
        <Table id="feasibility-people-table">
          <TableHead>
            <TableRow>
              <TableCell>Tool</TableCell>
              <TableCell>Description</TableCell>
              <TableCell width={150}>Date Created</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {personFeasibilitiesFields.map((people, personIndex) => (
              <Fragment key={people.id}>
                <TableRow>
                  <TableCell colSpan={3}>
                    <Typography variant={'body2'}>{people.name}</Typography>
                  </TableCell>
                </TableRow>
                {people.calculators.map((calculator, calculatorIndex) => (
                  <TableRow key={calculator.id}>
                    <TableCell>
                      <CheckboxField
                        control={control}
                        name={`annexures.personFeasibilities.${personIndex}.calculators.${calculatorIndex}.enabled`}
                      />
                      {calculator.name}
                    </TableCell>
                    <TableCell>{calculator.description}</TableCell>
                    <TableCell>{format(calculator.createdAt, DateFormat.DAY_MONTH_YEAR)}</TableCell>
                  </TableRow>
                ))}
              </Fragment>
            ))}
          </TableBody>
        </Table>
      </TableContainer>

      <Typography variant={'h4'}>People Details</Typography>

      {peopleFields.map((people, index) => (
        <Stack spacing={2} key={people.id}>
          <Typography variant={'h5'}>{people.name}</Typography>

          <Stack spacing={2} direction={'row'} flexWrap={'wrap'} bgcolor={grey[100]} paddingX={2} paddingY={1}>
            <FormControlLabel
              label={'Personal Details'}
              control={<CheckboxField control={control} name={`annexures.peopleDetails.${index}.personalDetails`} />}
            />

            <FormControlLabel
              label={'ID Information'}
              control={<CheckboxField control={control} name={`annexures.peopleDetails.${index}.idInformation`} />}
            />

            <FormControlLabel
              label={'Credit Information'}
              control={<CheckboxField control={control} name={`annexures.peopleDetails.${index}.creditInformation`} />}
            />

            <FormControlLabel
              label={'Address History'}
              control={<CheckboxField control={control} name={`annexures.peopleDetails.${index}.addressHistory`} />}
            />

            <FormControlLabel
              label={'Assets & Liabilities'}
              control={
                <CheckboxField control={control} name={`annexures.peopleDetails.${index}.assetsAndLiabilities`} />
              }
            />

            <FormControlLabel
              label={'Incomes'}
              control={<CheckboxField control={control} name={`annexures.peopleDetails.${index}.incomes`} />}
            />

            <FormControlLabel
              label={'Expenses'}
              control={<CheckboxField control={control} name={`annexures.peopleDetails.${index}.generalExpenses`} />}
            />
          </Stack>
        </Stack>
      ))}

      <Divider />

      <Typography variant={'h4'}>Other Configuration</Typography>

      <Stack spacing={1}>
        <FormControlLabel
          label={<Typography variant={'h6'}>Formulas Page</Typography>}
          control={<CheckboxField control={control} name={'annexures.includeFormulas'} />}
          sx={{ width: 'fit-content' }}
        />
      </Stack>
    </Stack>
  );
};
