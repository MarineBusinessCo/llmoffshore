// helpers.js

// Convert array to object using 'id' as key
function arrayToObjectById(array) {
    const result = {};
    array.forEach(item => {
      result[item.id] = item;
    });
    return result;
  }
  
  // Get the first result (or null if empty)
  function getFirstResult(array) {
    return array.length > 0 ? array[0] : null;
  }
  
  // Group array items by a specific field
  function groupByField(array, field) {
    const result = {};
    array.forEach(item => {
      const key = item[field];
      if (!result[key]) {
        result[key] = [];
      }
      result[key].push(item);
    });
    return result;
  }
  
  // Sort array by a specific field (ascending)
  function sortByField(array, field) {
    return [...array].sort((a, b) => {
      if (a[field] < b[field]) return -1;
      if (a[field] > b[field]) return 1;
      return 0;
    });
  }
  
  // Export all helpers
  module.exports = {
    arrayToObjectById,
    getFirstResult,
    groupByField,
    sortByField
  };
  