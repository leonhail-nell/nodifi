import { tabHeaders } from '@/constants';
import { BusinessEntityData, TabHeader, TabItemsValue } from '@/types';
import { type TypeOfEnumsAbrEntityStatus, type TypeOfEnumsAuState } from '@/types/enums';
import { formatAbnAcn } from '@/utils';
import { format } from 'date-fns';

export interface ParseNameSearchResultsInterface {
  name: string;
  abn: string;
  status: TypeOfEnumsAbrEntityStatus;
  state: TypeOfEnumsAuState;
  postcode: string;
}

export const parseNameSearchResults = <T extends App.Nodifi.Abr.Data.SearchResult>(
  results?: T[]
): ParseNameSearchResultsInterface[] => {
  const getValue = <K extends T>(result: K, dataKey: keyof K, key: string) => {
    const value = result[dataKey];

    if (Array.isArray(value) && value.length > 0) {
      return value
        .map((v) => {
          return v[key];
        })
        .join('');
    }

    return '';
  };
  return results?.map((result) => {
    return {
      name:
        getValue(result, 'businessName', 'organisationName') ||
        getValue(result, 'legalName', 'givenName') ||
        getValue(result, 'legalName', 'fullName') ||
        getValue(result, 'mainName', 'organisationName') ||
        getValue(result, 'mainTradingName', 'organisationName') ||
        getValue(result, 'otherTradingName', 'organisationName'),
      abn: formatAbnAcn(getValue(result, 'ABN', 'identifierValue')),
      state: getValue(result, 'mainBusinessPhysicalAddress', 'stateCode'),
      status: getValue(result, 'ABN', 'identifierStatus'),
      postcode: getValue(result, 'mainBusinessPhysicalAddress', 'postcode'),
    };
  }) as ParseNameSearchResultsInterface[];
};

export const parseAbnCurrentResult = <T extends App.Nodifi.Abr.Data.BusinessEntity, TB extends BusinessEntityData>(
  data: T
): TabItemsValue[] => {
  return tabHeaders
    .map((header: TabHeader): TabItemsValue | TabItemsValue[] => {
      const tempData = header.dataKey ? data[header.dataKey] : null;
      if (Array.isArray(tempData) && tempData.length !== 0) {
        if (header.dataKey === 'ABN') {
          return {
            text: header.text,
            isCopied: {
              id: `${header.dataField}${header.dataKey}Current`,
              value: false,
            },
            value: getTabItemsValue(tempData[0], header.dataKey, header.dataField),
          };
        } else {
          return tempData
            .filter((df: TB) => 'effectiveTo' in df && df.effectiveTo === null)
            .map((d: TB, index: number) => {
              return {
                text: header.text,
                isCopied: {
                  id: `${header.dataField}${header.dataKey}Current${index}`,
                  value: false,
                },
                value: d ? getTabItemsValue(d, header.dataKey, header.dataField) : '',
              };
            });
        }
      } else {
        return {
          text: header.text,
          isCopied: {
            id: `${header.dataField}${header.dataKey}Current`,
            value: false,
          },
          value:
            tempData && !Array.isArray(tempData) ? getTabItemsValue(tempData, header.dataKey, header.dataField) : '',
        };
      }
    })
    .flat(1);
};

export const parseAbnHistoricalResult = <T extends App.Nodifi.Abr.Data.BusinessEntity, TB extends BusinessEntityData>(
  data: T
): TabItemsValue[] => {
  return tabHeaders
    .map((header: TabHeader): TabItemsValue | TabItemsValue[] => {
      const tempData = header.dataKey ? data[header.dataKey] : null;
      if (Array.isArray(tempData) && tempData.length > 0 && header.dataKey !== 'ABN') {
        return tempData.map((d: TB, index: number) => {
          return {
            text: header.text,
            isCopied: {
              id: `${header.dataField}${header.dataKey}Historical${index}`,
              value: false,
            },
            value: d
              ? `${getTabItemsValue(d, header.dataKey, header.dataField)}|${
                  d?.effectiveTo ? 'Cancelled: ' + format(new Date(d.effectiveTo), 'dd MMM yyyy') : `(current)`
                }`
              : '',
          };
        });
      } else {
        return {
          text: header.text,
          isCopied: {
            id: `${header.dataField}${header.dataKey}Historical`,
            value: false,
          },
          value:
            tempData && !Array.isArray(tempData) ? getTabItemsValue(tempData, header.dataKey, header.dataField) : '',
        };
      }
    })
    .flat(1);
};

const formatTabValue = (data?: string, field?: string) => {
  switch (field) {
    case 'identifierValue':
      return data ? formatAbnAcn(data) : '';
    case 'ASICNumber':
      return data ? formatAbnAcn(data) : '';
    case 'effectiveFrom':
      return data ? `Active from ${format(new Date(data), 'dd MMM yyyy')}` : '';
    default:
      return data;
  }
};

const formatAddress = <T extends BusinessEntityData>(data: T) => {
  return `${data['stateCode']} ${data['postcode']}`;
};

const getTabItemsValue = <TB extends BusinessEntityData, T extends App.Nodifi.Abr.Data.BusinessEntity>(
  data: TB,
  dataKey?: keyof T,
  fieldKey?: keyof TB
): string => {
  if (typeof data === 'object') {
    const value = data && fieldKey ? formatTabValue(data[fieldKey] as string, fieldKey as string) : undefined;
    return dataKey === 'mainBusinessPhysicalAddress' ? formatAddress(data) : value ? value : '';
  } else {
    const value = formatTabValue(data as string, 'ASICNumber');
    return value ? value : '';
  }
};
