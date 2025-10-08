import DeleteOutlineSharp from '@mui/icons-material/DeleteOutlineSharp';
import {
  Button,
  Table,
  TableBody,
  TableCell,
  TableFooter,
  TableHead,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../../schemas';
import { CalculatorTableContainer } from '../common/CalculatorTableContainer.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../Forms/MaskedNumberField.component';

interface PropertiesTableProps {
  propertyTotal?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.PropertyTotal;
}

export const PropertiesTable = ({ propertyTotal }: PropertiesTableProps) => {
  const {
    watch,
    control,
    register,
    formState: { errors },
  } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();

  const {
    fields: properties,
    append: appendPropertyField,
    remove: removePropertyField,
  } = useFieldArray({
    control,
    name: 'input.properties',
  });

  const propertiesFields = watch('input.properties');

  const shouldAppendField = useCallback(
    (index: number) => {
      return !propertiesFields[index + 1];
    },
    [propertiesFields]
  );

  const handleAddFieldArray = useCallback(
    (index: number) => {
      if (shouldAppendField(index)) {
        appendPropertyField(
          {
            typeOfProperty: '',
            units: '',
            unitValue: '',
          },
          { shouldFocus: false }
        );
      }
    },
    [appendPropertyField, shouldAppendField]
  );

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      removePropertyField(index);
    },
    [removePropertyField]
  );

  const renderDeleteIcon = (index: number) => {
    const isNotLastRow = properties.length !== index + 1;

    return (
      isNotLastRow && (
        <Button variant={'text'} onClick={() => handleRemoveFieldArray(index)} sx={{ minWidth: 'auto', p: 0 }}>
          <DeleteOutlineSharp fontSize={'small'} color={'error'} />
        </Button>
      )
    );
  };

  return (
    <>
      <Typography variant={'h3'}>Properties</Typography>

      <CalculatorTableContainer sx={{ width: '100%' }}>
        <Table data-testid={'propertyTable'}>
          <TableHead>
            <TableRow>
              <TableCell size={'small'} width={375}>
                Property Type
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Units
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Units Value
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                Gross Realisable Value
              </TableCell>
              <TableCell />
            </TableRow>
          </TableHead>
          <TableBody>
            {properties.map((field, index) => (
              <TableRow key={field.id}>
                <TableCell size={'small'} width={375}>
                  <FieldWrapper
                    fieldId={'type'}
                    error={!!errors.input?.properties?.[index]?.typeOfProperty}
                    errorMessage={errors.input?.properties?.[index]?.typeOfProperty?.message}
                    onChange={() => handleAddFieldArray(index)}
                    disableHelperText
                    renderField={(error) => (
                      <TextField
                        id={'type'}
                        {...register(`input.properties.${index}.typeOfProperty`)}
                        placeholder={'Add property type'}
                        error={error}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'}>
                  <FieldWrapper
                    fieldId={'units'}
                    disableHelperText
                    error={!!errors.input?.properties?.[index]?.units}
                    errorMessage={errors.input?.properties?.[index]?.units?.message}
                    onChange={() => handleAddFieldArray(index)}
                    renderField={(error) => (
                      <MaskedNumberField
                        id={`input.properties.${index}.units`}
                        name={`input.properties.${index}.units`}
                        control={control}
                        error={error}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'}>
                  <FieldWrapper
                    fieldId={'unitsValue'}
                    error={!!errors.input?.properties?.[index]?.unitValue}
                    errorMessage={errors.input?.properties?.[index]?.unitValue?.message}
                    onChange={() => handleAddFieldArray(index)}
                    disableHelperText
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`input.properties.${index}.unitValue`}
                        name={`input.properties.${index}.unitValue`}
                        placeholder={''}
                        error={error}
                        decimalScale={2}
                      />
                    )}
                  />
                </TableCell>
                <TableCell size={'small'} width={250} align={'right'}>
                  {propertyTotal?.grossValues?.find((value) => value.index === index)?.grossValue?.currency}
                </TableCell>
                <TableCell width={55}>{renderDeleteIcon(index)}</TableCell>
              </TableRow>
            ))}
          </TableBody>
          <TableFooter>
            <TableRow>
              <TableCell size={'small'} width={375}>
                Total
              </TableCell>
              <TableCell size={'small'} align={'right'}>
                {propertyTotal?.totalProperties ?? 0}
              </TableCell>
              <TableCell size={'small'} />
              <TableCell size={'small'} align={'right'}>
                {propertyTotal?.grossRealisableValue?.currency ?? formatCurrency(0.0, 0)}
              </TableCell>
              <TableCell />
            </TableRow>
          </TableFooter>
        </Table>
      </CalculatorTableContainer>
    </>
  );
};
