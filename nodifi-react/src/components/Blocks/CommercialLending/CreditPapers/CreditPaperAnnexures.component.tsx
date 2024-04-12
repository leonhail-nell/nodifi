import { CheckboxField } from '@/components';
import { CreditPaperWizardSchemaType } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.schema';
import {
  Checkbox,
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
import { Fragment, useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';

const businesses = [
  {
    id: '1',
    name: 'Grapes Co. Pty Ltd',
    calculators: [
      {
        id: 'c1',
        name: 'Property Development Funding Worksheet',
        description: '123, Some Street, Adelaide, South Australia 5000',
        dateCreated: '01/01/2023',
      },
    ],
  },
  {
    id: '2',
    name: 'Beers Co. Pty Ltd',
    calculators: [
      {
        id: 'c2',
        name: 'Property Development Funding Worksheet',
        description: '123, Some Street, Adelaide, South Australia 5000',
        dateCreated: '01/01/2023',
      },
    ],
  },
];

const people = [
  {
    id: '3',
    name: 'Bob Jones',
    calculators: [
      {
        id: 'c3',
        name: 'Big BAS Calculator',
        description: '123, Some Street, Adelaide, South Australia 5000',
        dateCreated: '01/01/2023',
      },
      {
        id: 'c5',
        name: 'Financial scorecard',
        description: '123, Some Street, Adelaide, South Australia 5000',
        dateCreated: '01/01/2023',
      },
    ],
  },
  {
    id: '4',
    name: 'John Wick',
    calculators: [
      {
        id: 'c4',
        name: 'My first calculation',
        description: '123, Some Street, Adelaide, South Australia 5000',
        dateCreated: '01/01/2023',
      },
    ],
  },
];

export const CreditPaperAnnexures = () => {
  const { control, watch, setValue, register } = useFormContext<CreditPaperWizardSchemaType>();

  const { fields: peopleFields } = useFieldArray({
    control,
    name: 'annexures.peopleDetails',
  });

  const feasibility = watch('annexures.feasibility');

  const isSelected = useCallback((id: string) => feasibility.indexOf(id) !== -1, [feasibility]);

  const handleClickRow = useCallback(
    (calculator: string) => {
      setValue(
        'annexures.feasibility',
        isSelected(calculator) ? feasibility.filter((id) => id !== calculator) : [...feasibility, calculator]
      );
    },
    [feasibility, isSelected, setValue]
  );

  // Register field that does that have a physical input
  register('annexures.feasibility');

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
            {businesses.map((business) => (
              <Fragment key={business.id}>
                <TableRow key={business.id}>
                  <TableCell colSpan={3}>
                    <Typography variant={'body2'}>{business.name}</Typography>
                  </TableCell>
                </TableRow>
                {business.calculators.map((calculator) => (
                  <TableRow key={calculator.id} onClick={() => handleClickRow(calculator.id)}>
                    <TableCell>
                      <Checkbox size={'small'} checked={isSelected(calculator.id)} />
                      {calculator.name}
                    </TableCell>
                    <TableCell>{calculator.description}</TableCell>
                    <TableCell>{calculator.dateCreated}</TableCell>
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
            {people.map((people) => (
              <Fragment key={people.id}>
                <TableRow>
                  <TableCell colSpan={3}>
                    <Typography variant={'body2'}>{people.name}</Typography>
                  </TableCell>
                </TableRow>
                {people.calculators.map((calculator) => (
                  <TableRow key={calculator.id} onClick={() => handleClickRow(calculator.id)}>
                    <TableCell>
                      <Checkbox size={'small'} checked={isSelected(calculator.id)} />
                      {calculator.name}
                    </TableCell>
                    <TableCell>{calculator.description}</TableCell>
                    <TableCell>{calculator.dateCreated}</TableCell>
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
              label={'General Expenses'}
              control={<CheckboxField control={control} name={`annexures.peopleDetails.${index}.generalExpenses`} />}
            />
          </Stack>

          <Divider />
        </Stack>
      ))}
    </Stack>
  );
};
