import { tabHeaders } from '@/constants';
import { formatAbn, formatAcn } from '@/services';
import { BusinessEntityData, TabItemsValue } from '@/types';
import { type TypeOfEnumsAbrEntityStatus, type TypeOfEnumsAuState } from '@/types/enums';
import moment from 'moment';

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
      abn: formatAbn(getValue(result, 'ABN', 'identifierValue')),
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
    .map((header) => {
      const tempData = data[header.dataKey as keyof T];
      if (Array.isArray(tempData) && tempData.length !== 0) {
        if (header.dataKey === 'ABN') {
          return {
            text: header.text,
            isCopied: {
              id: `${header.dataField}${header.dataKey}Current`,
              value: false,
            },
            value: getTabItemsValue(tempData[0], header.dataKey, header.dataField),
          } as TabItemsValue;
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
                value: d ? getTabItemsValue(d, header.dataKey as keyof T, header.dataField as keyof TB) : '',
              } as TabItemsValue;
            });
        }
      } else {
        return {
          text: header.text,
          isCopied: {
            id: `${header.dataField}${header.dataKey}Current`,
            value: false,
          },
          value: tempData
            ? getTabItemsValue(tempData as TB, header.dataKey as keyof T, header.dataField as keyof TB)
            : '',
        } as TabItemsValue;
      }
    })
    .flat(1) as TabItemsValue[];
};

export const parseAbnHistoricalResult = <T extends App.Nodifi.Abr.Data.BusinessEntity, TB extends BusinessEntityData>(
  data: T
): TabItemsValue[] => {
  return tabHeaders
    .map((header) => {
      const tempData = data[header.dataKey as keyof T];
      return (
        Array.isArray(tempData) &&
        tempData.length > 1 &&
        tempData
          .filter((df: TB) => 'effectiveTo' in df && df.effectiveTo !== null)
          .map((d: TB, index: number) => {
            return {
              text: header.text,
              isCopied: {
                id: `${header.dataField}${header.dataKey}Historical${index}`,
                value: false,
              },
              value: d
                ? `${getTabItemsValue(d, header.dataKey as keyof T, header.dataField as keyof TB)}|Cancelled: ${moment(
                    d.effectiveTo
                  ).format('DD MMMM YYYY')}`
                : '',
            } as TabItemsValue;
          })
      );
    })
    .flat(1)
    .filter((item) => item !== false) as TabItemsValue[];
};

const formatTabValue = (data: string, field: string) => {
  switch (field) {
    case 'identifierValue':
      return formatAbn(data);
    case 'ASICNumber':
      return formatAcn(data);
    case 'effectiveFrom':
      return `Active from ${moment(data).format('DD MMMM YYYY')}`;
    default:
      return data;
  }
};

const formatAddress = <T extends BusinessEntityData>(data: T, field: string) => {
  const fieldKeys = field.split('|');
  return fieldKeys.map((key) => data[key as keyof T]).join(' ');
};

const getTabItemsValue = <TB extends BusinessEntityData, T extends App.Nodifi.Abr.Data.BusinessEntity>(
  data: TB,
  dataKey: keyof T,
  fieldKey: keyof TB
): string => {
  if (typeof data === 'object') {
    return dataKey === 'mainBusinessPhysicalAddress'
      ? formatAddress(data, fieldKey as string)
      : formatTabValue(data[fieldKey] as string, fieldKey as string);
  } else {
    return formatTabValue(data, 'ASICNumber');
  }
};
