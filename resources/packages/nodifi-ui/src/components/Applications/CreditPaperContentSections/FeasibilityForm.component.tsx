import {
  Button,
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
import { format } from 'date-fns';
import { Fragment, useCallback } from 'react';
import { FieldPath, useFieldArray, useFormContext, useWatch } from 'react-hook-form';
import { DateFormat } from '../../../constants';
import { CreditPaperContentSchemaType } from '../../../schemas';
import { CheckboxField } from '../../Forms/CheckboxField.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { ContentSection } from '../ContentSection.component';

export const FeasibilityForm = ({ isPrimaryBorrowerBusiness = true }: { isPrimaryBorrowerBusiness?: boolean }) => {
  const { control, setValue, getValues } = useFormContext<CreditPaperContentSchemaType>();

  const { fields: businesses } = useFieldArray({
    control,
    name: 'feasibility.businesses',
  });

  const { fields: people } = useFieldArray({
    control,
    name: 'feasibility.people',
  });

  const feasibility = useWatch({
    control,
    name: 'feasibility',
  });

  const optionsSelected =
    feasibility?.businesses?.some((business) => business.tools.some((tool) => tool.enabled)) ||
    feasibility?.people?.some((person) => person.tools.some((tool) => tool.enabled));

  const handleToggleSelectAll = useCallback(() => {
    businesses?.map((business, index) => {
      business.tools.map((_, toolIndex) => {
        setValue(`feasibility.businesses.${index}.tools.${toolIndex}.enabled`, !optionsSelected);
      });
    });

    people?.map((person, index) => {
      person.tools.map((_, toolIndex) => {
        setValue(`feasibility.people.${index}.tools.${toolIndex}.enabled`, !optionsSelected);
      });
    });
  }, [setValue, optionsSelected, businesses, people]);

  const handleToggleField = useCallback(
    (fieldName: FieldPath<CreditPaperContentSchemaType>) => {
      const currentValue = getValues(fieldName);
      setValue(fieldName, !currentValue);
    },
    [setValue, getValues]
  );

  return (
    <ContentSection
      heading={'Feasibility'}
      pageBreak={feasibility.pageBreak}
      enabled={feasibility.enabled}
      expanded={feasibility.expanded}
      onEnabled={(enabled) => setValue('feasibility.enabled', enabled)}
      onExpanded={(expanded) => setValue('feasibility.expanded', expanded)}
    >
      <Stack spacing={2} alignItems={'flex-start'}>
        <Button variant={'light'} color={'secondary'} onClick={handleToggleSelectAll}>
          {optionsSelected ? 'Deselect All' : 'Select All'}
        </Button>

        <Stack spacing={2} flexDirection={isPrimaryBorrowerBusiness ? 'column' : 'column-reverse'} width={'100%'}>
          {businesses.length > 0 && (
            <Stack spacing={2}>
              <Typography variant={'h4'}>Organisations</Typography>

              <TableContainer>
                <Table data-testid="feasibility-businesses-table">
                  <TableHead>
                    <TableRow>
                      <TableCell width={350}>Tool</TableCell>
                      <TableCell>Description</TableCell>
                      <TableCell width={150}>Date Created</TableCell>
                    </TableRow>
                  </TableHead>
                  <TableBody>
                    {businesses.map((business, index) => (
                      <Fragment key={business.id}>
                        <StyledTableRow noCursor noHover>
                          <TableCell colSpan={3}>
                            <Typography variant={'body2'}>{business.name}</Typography>
                          </TableCell>
                        </StyledTableRow>
                        {business.tools.length > 0 ? (
                          business.tools.map((tool, toolIndex) => (
                            <TableRow
                              key={tool.id}
                              onClick={() =>
                                handleToggleField(`feasibility.businesses.${index}.tools.${toolIndex}.enabled`)
                              }
                            >
                              <TableCell>
                                <CheckboxField
                                  control={control}
                                  name={`feasibility.businesses.${index}.tools.${toolIndex}.enabled`}
                                />
                                {tool.name}
                              </TableCell>
                              <TableCell>{tool.description}</TableCell>
                              <TableCell>{format(tool.createdAt, DateFormat.DAY_MONTH_YEAR)}</TableCell>
                            </TableRow>
                          ))
                        ) : (
                          <TableRow>
                            <TableCell colSpan={3}>
                              <Typography align={'center'}>No tools found</Typography>
                            </TableCell>
                          </TableRow>
                        )}
                        <StyledTableRow
                          noBorderBottom={index === businesses.length - 1}
                          onClick={() => handleToggleField(`feasibility.businesses.${index}.pageBreak`)}
                        >
                          <TableCell colSpan={3}>
                            <CheckboxField control={control} name={`feasibility.businesses.${index}.pageBreak`} />
                            Page Break
                          </TableCell>
                        </StyledTableRow>
                      </Fragment>
                    ))}
                  </TableBody>
                </Table>
              </TableContainer>
            </Stack>
          )}

          {people.length > 0 && (
            <Stack spacing={2}>
              <Typography variant={'h4'}>Individuals</Typography>

              <TableContainer>
                <Table data-testid="feasibility-people-table">
                  <TableHead>
                    <TableRow>
                      <TableCell width={350}>Tool</TableCell>
                      <TableCell>Description</TableCell>
                      <TableCell width={150}>Date Created</TableCell>
                    </TableRow>
                  </TableHead>
                  <TableBody>
                    {people.length > 0 ? (
                      people.map((person, index) => (
                        <Fragment key={person.id}>
                          <StyledTableRow noCursor noHover>
                            <TableCell colSpan={3}>
                              <Typography variant={'body2'}>{person.name}</Typography>
                            </TableCell>
                          </StyledTableRow>
                          {person.tools.length > 0 ? (
                            person.tools.map((tool, toolIndex) => (
                              <TableRow
                                key={tool.id}
                                onClick={() =>
                                  handleToggleField(`feasibility.people.${index}.tools.${toolIndex}.enabled`)
                                }
                              >
                                <TableCell>
                                  <CheckboxField
                                    control={control}
                                    name={`feasibility.people.${index}.tools.${toolIndex}.enabled`}
                                  />
                                  {tool.name}
                                </TableCell>
                                <TableCell>{tool.description}</TableCell>
                                <TableCell>{format(tool.createdAt, DateFormat.DAY_MONTH_YEAR)}</TableCell>
                              </TableRow>
                            ))
                          ) : (
                            <TableRow>
                              <TableCell colSpan={3}>
                                <Typography align={'center'}>No tools found</Typography>
                              </TableCell>
                            </TableRow>
                          )}
                          <StyledTableRow
                            noBorderBottom={index === people.length - 1}
                            onClick={() => handleToggleField(`feasibility.people.${index}.pageBreak`)}
                          >
                            <TableCell colSpan={3}>
                              <CheckboxField control={control} name={`feasibility.people.${index}.pageBreak`} />
                              Page Break
                            </TableCell>
                          </StyledTableRow>
                        </Fragment>
                      ))
                    ) : (
                      <TableRow>
                        <TableCell colSpan={3}>
                          <Typography align={'center'}>No people found</Typography>
                        </TableCell>
                      </TableRow>
                    )}
                  </TableBody>
                </Table>
              </TableContainer>
            </Stack>
          )}
        </Stack>

        <FormControlLabel
          label={'Page break after content'}
          data-testid={'feasibility.pageBreak'}
          control={<CheckboxField control={control} name={'feasibility.pageBreak'} />}
        />
      </Stack>
    </ContentSection>
  );
};
