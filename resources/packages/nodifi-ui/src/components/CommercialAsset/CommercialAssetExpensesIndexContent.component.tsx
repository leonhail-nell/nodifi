import Map from '@mui/icons-material/Map';
import { Button, Stack, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Link, useParams } from 'react-router-dom';
import { useNode } from '../../hooks';
import { ExpensesSchemaType } from '../../schemas';
import { DisplayableExpenses } from '../../types';
import { BankStatementsLoader } from '../BankStatements/BankStatementsLoader.component';
import { AccommodationExpenses } from '../Blocks/Expenses/AccommodationExpenses.component';
import { EditAccommodationExpensesDrawer } from '../Blocks/Expenses/EditAccommodationExpensesDrawer.component';
import { MonthlyLivingExpenses } from '../Blocks/Expenses/MonthlyLivingExpenses.component';
import { BankStatementDataCard } from '../Cards/BankStatementDataCard.component';

interface CommercialAssetExpensesIndexContentProps {
  monthlyLivingExpenses: ExpensesSchemaType;
  accommodationExpenses?: App.ApplicationForms.Expenses.Data.Responses.ExpenseData[];
  accommodationExpense?: App.ApplicationForms.Expenses.Data.Responses.ExpenseData;
  onEditAccommodationExpense?: (data: App.ApplicationForms.Expenses.Data.Responses.ExpenseData) => void;
  displayableExpenses?: DisplayableExpenses;
}

export const CommercialAssetExpensesIndexContent = ({
  monthlyLivingExpenses,
  accommodationExpenses,
  accommodationExpense,
  onEditAccommodationExpense,
  displayableExpenses,
}: CommercialAssetExpensesIndexContentProps) => {
  const { application, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);

  const applicants = useMemo(() => {
    if (node) {
      return [node];
    }

    return [];
  }, [node]);

  const assignedTo = useMemo(() => {
    if (node?.entity.id) {
      return [node.entity.id];
    }

    return [];
  }, [node?.entity.id]);

  return (
    <Stack>
      <EditAccommodationExpensesDrawer applicants={applicants} assignedTo={assignedTo} expense={accommodationExpense} />

      <Stack spacing={2}>
        <Stack spacing={2}>
          <Typography variant="h4">Accommodation Expenses</Typography>

          <AccommodationExpenses expenses={accommodationExpenses} onClickEditRow={onEditAccommodationExpense} />
        </Stack>

        <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
          <Typography variant="h4">Monthly Household Living Expenses</Typography>

          <Link to={'./edit'}>
            <Button variant="light" startIcon={<Map />}>
              Guided Form
            </Button>
          </Link>
        </Stack>

        <BankStatementsLoader>
          <BankStatementDataCard monthlyLivingExpenses={monthlyLivingExpenses} />
        </BankStatementsLoader>

        <MonthlyLivingExpenses displayableExpenses={displayableExpenses} />
      </Stack>
    </Stack>
  );
};
